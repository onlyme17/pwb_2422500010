<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_controller extends CI_Controller
{
    private $pelanggan;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Keranjang_model', 'keranjang_model');
        $this->load->model('Keranjang_produk_model', 'keranjang_produk_model');
        $this->load->model('Produk_model', 'produk_model');
        $this->load->model('Pelanggan_model', 'pelanggan_model');
        $this->pelanggan = $this->session->userdata('pelanggan_login');
    }

    private function wajib_login()
    {
        if (!$this->pelanggan || empty($this->pelanggan['id'])) {
            $this->session->set_flashdata('message', 'Silakan login terlebih dahulu untuk menggunakan keranjang belanja.');
            redirect('login');
            return false;
        }
        return true;
    }

    private function render_keranjang($data)
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'Keranjang Belanja';
        $data['pelanggan_login'] = $this->pelanggan;
        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/keranjang', $data);
        $this->load->view('ecom/template/footer');
    }

    private function hitung_total($id_keranjang)
    {
        $items = $this->keranjang_produk_model->get_by_keranjang($id_keranjang);
        $total = 0;
        foreach ($items as $item) {
            $total += (int) $item['harga'] * (int) $item['jumlah'];
        }
        $this->keranjang_model->update_total($id_keranjang, $total);
        return $total;
    }

    public function index()
    {
        if (!$this->wajib_login()) return;

        $keranjang = $this->keranjang_model->get_or_create($this->pelanggan['id']);
        if (!$keranjang) {
            show_error('Keranjang belum dapat dibuat. Pastikan database sudah diperbarui.', 500);
            return;
        }

        $items = $this->keranjang_produk_model->get_by_keranjang($keranjang['id_keranjang']);
        $total = $this->hitung_total($keranjang['id_keranjang']);

        foreach ($items as &$item) {
            $gambar = $this->db->select('nama_gambar')
                ->where('produk_id', (int) $item['produk_id'])
                ->limit(1)->get('produk_gambar')->row_array();
            $item['gambar'] = $gambar ? $gambar['nama_gambar'] : '';
        }
        unset($item);

        $this->render_keranjang(array(
            'items' => $items,
            'total' => $total,
            'id_keranjang' => (int) $keranjang['id_keranjang']
        ));
    }

    public function tambah($id_produk = 0)
    {
        if (!$this->wajib_login()) return;

        $id_produk = $id_produk ? (int) $id_produk : (int) $this->input->post('id_produk');
        $jumlah = (int) $this->input->post('jumlah');
        if ($jumlah < 1) $jumlah = 1;

        $produk = $this->produk_model->get_by_id($id_produk);
        if (!$produk) {
            show_404();
            return;
        }
        if ((int) $produk['stok'] < 1 || $jumlah > (int) $produk['stok']) {
            $this->session->set_flashdata('message', 'Jumlah pembelian tidak valid atau melebihi stok tersedia.');
            redirect('produk/' . $id_produk);
            return;
        }

        $keranjang = $this->keranjang_model->get_or_create($this->pelanggan['id']);
        if (!$keranjang) {
            show_error('Keranjang belum dapat dibuat. Periksa struktur tabel database.', 500);
            return;
        }

        $this->db->trans_begin();
        $item = $this->keranjang_produk_model->get_by_produk($keranjang['id_keranjang'], $id_produk);
        $jumlah_baru = $jumlah + ($item ? (int) $item['jumlah'] : 0);

        if ($jumlah_baru > (int) $produk['stok']) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('message', 'Jumlah produk di keranjang melebihi stok yang tersedia.');
            redirect('produk/' . $id_produk);
            return;
        }

        if ($item) {
            $this->keranjang_produk_model->ubah(
                array('jumlah' => $jumlah_baru),
                $item['id_keranjang_produk']
            );
        } else {
            $this->keranjang_produk_model->tambah(array(
                'keranjang_id' => (int) $keranjang['id_keranjang'],
                'produk_id' => $id_produk,
                'jumlah' => $jumlah
            ));
        }

        $this->hitung_total($keranjang['id_keranjang']);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('message', 'Produk gagal ditambahkan. Silakan coba kembali.');
            redirect('produk/' . $id_produk);
            return;
        }
        $this->db->trans_commit();

        $this->session->set_flashdata('message', 'Produk berhasil ditambahkan ke keranjang.');
        redirect('keranjang');
    }

    public function ubah()
    {
        if (!$this->wajib_login()) return;

        $id_item = (int) $this->input->post('id_keranjang_produk');
        $jumlah = (int) $this->input->post('jumlah');
        $item = $this->keranjang_produk_model->get_by_id($id_item);

        if (!$item || $jumlah < 1) {
            $this->session->set_flashdata('message', 'Data keranjang tidak valid.');
            redirect('keranjang');
            return;
        }

        $keranjang = $this->keranjang_model->get_by_id($item['keranjang_id']);
        if (!$keranjang || (int) $keranjang['pelanggan_id'] !== (int) $this->pelanggan['id']) {
            show_404();
            return;
        }

        $produk = $this->produk_model->get_by_id($item['produk_id']);
        if (!$produk || $jumlah > (int) $produk['stok']) {
            $this->session->set_flashdata('message', 'Jumlah melebihi stok produk yang tersedia.');
            redirect('keranjang');
            return;
        }

        $this->db->trans_begin();
        $this->keranjang_produk_model->ubah(array('jumlah' => $jumlah), $id_item);
        $this->hitung_total($keranjang['id_keranjang']);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('message', 'Jumlah produk gagal diperbarui.');
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('message', 'Jumlah produk berhasil diperbarui.');
        }
        redirect('keranjang');
    }

    public function hapus($id_item = 0)
    {
        if (!$this->wajib_login()) return;

        $id_item = $id_item ? (int) $id_item : (int) $this->input->post('id_keranjang_produk');
        $item = $this->keranjang_produk_model->get_by_id($id_item);
        if (!$item) {
            $this->session->set_flashdata('message', 'Produk tidak ditemukan di keranjang.');
            redirect('keranjang');
            return;
        }

        $keranjang = $this->keranjang_model->get_by_id($item['keranjang_id']);
        if (!$keranjang || (int) $keranjang['pelanggan_id'] !== (int) $this->pelanggan['id']) {
            show_404();
            return;
        }

        $this->db->trans_begin();
        $this->keranjang_produk_model->hapus($id_item);
        $this->hitung_total($keranjang['id_keranjang']);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('message', 'Produk gagal dihapus dari keranjang.');
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('message', 'Produk berhasil dihapus dari keranjang.');
        }
        redirect('keranjang');
    }

    public function checkout()
    {
        if (!$this->wajib_login()) return;

        $keranjang = $this->keranjang_model->get_by_pelanggan($this->pelanggan['id']);
        if (!$keranjang) {
            $this->session->set_flashdata('message', 'Keranjang masih kosong.');
            redirect('keranjang');
            return;
        }

        $items = $this->keranjang_produk_model->get_by_keranjang($keranjang['id_keranjang']);
        if (empty($items)) {
            $this->session->set_flashdata('message', 'Keranjang masih kosong.');
            redirect('keranjang');
            return;
        }

        $total = 0;
        foreach ($items as $item) {
            if ((int) $item['jumlah'] > (int) $item['stok']) {
                $this->session->set_flashdata('message', 'Stok ' . $item['nama'] . ' tidak mencukupi. Perbarui jumlah keranjang.');
                redirect('keranjang');
                return;
            }
            $total += (int) $item['harga'] * (int) $item['jumlah'];
        }

        $this->db->trans_begin();
        $this->db->insert('pesanan', array(
            'pelanggan_id' => (int) $this->pelanggan['id'],
            'total' => $total,
            'status' => 'baru'
        ));
        $id_pesanan = $this->db->insert_id();

        if ($id_pesanan) {
            foreach ($items as $item) {
                $this->db->insert('pesanan_produk', array(
                    'pesanan_id' => $id_pesanan,
                    'produk_id' => (int) $item['produk_id'],
                    'jumlah' => (int) $item['jumlah'],
                    'harga' => (int) $item['harga']
                ));
                $this->db->where('id_produk', (int) $item['produk_id']);
                $this->db->set('stok', 'stok - ' . (int) $item['jumlah'], false);
                $this->db->update('produk');
            }
            $this->keranjang_produk_model->hapus_semua($keranjang['id_keranjang']);
            $this->keranjang_model->update_total($keranjang['id_keranjang'], 0);
        }

        if (!$id_pesanan || $this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('message', 'Checkout gagal diproses. Silakan coba kembali.');
            redirect('keranjang');
            return;
        }

        $this->db->trans_commit();
        $this->session->set_flashdata('message', 'Pesanan #' . $id_pesanan . ' berhasil dibuat. Silakan lanjutkan proses pembayaran.');
        redirect('pesanan');
    }
}
