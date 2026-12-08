<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pembayaran_model', 'pembayaran_model');
        $this->load->model('Pesanan_model', 'pesanan_model');
        $this->load->model('Pesanan_produk_model', 'pesanan_produk_model');
        $this->load->model('Pelanggan_model', 'pelanggan_model');
    }

    public function index($pesanan_id = null)
    {
        $pelanggan = $this->session->userdata('pelanggan_login');
        if (!$pelanggan || empty($pelanggan['id'])) {
            redirect('login');
            return;
        }

        if ($pesanan_id === null || !ctype_digit((string) $pesanan_id) || (int) $pesanan_id < 1) {
            show_404();
            return;
        }

        $pesanan = $this->pesanan_model->get_by_id_pelanggan((int) $pesanan_id, (int) $pelanggan['id']);
        if (!$pesanan) {
            show_404();
            return;
        }

        $items = $this->pesanan_produk_model->get_by_id_pesanan((int) $pesanan_id);
        if (!$items) {
            show_404();
            return;
        }

        // Hitung ulang di server dari snapshot harga pada detail pesanan.
        $total = 0;
        foreach ($items as $item) {
            $total += (int) $item['harga'] * (int) $item['jumlah'];
        }

        $pembayaran = $this->pembayaran_model->get_by_pesanan((int) $pesanan_id);
        $data = array(
            'title' => 'Pembayaran Pesanan #' . (int) $pesanan_id,
            'pelanggan_login' => $pelanggan,
            'pesanan' => $pesanan,
            'items' => $items,
            'total' => $total,
            'pembayaran' => $pembayaran,
            'error_upload' => ''
        );

        if ($this->input->method(TRUE) === 'POST') {
            if ($pembayaran && $pembayaran['status'] === 'Bayar') {
                $this->session->set_flashdata('message', 'Pesanan ini sudah dibayar.');
                redirect('pembayaran/' . (int) $pesanan_id);
                return;
            }

            $upload_path = FCPATH . 'uploads/pembayaran/';
            if (!is_dir($upload_path) && !mkdir($upload_path, 0755, true) && !is_dir($upload_path)) {
                $data['error_upload'] = 'Folder uploads/pembayaran tidak dapat dibuat.';
            } else {
                $config = array(
                    'upload_path' => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|pdf',
                    'max_size' => 2048,
                    'file_name' => 'bayar-' . (int) $pesanan_id,
                    'overwrite' => TRUE,
                    'remove_spaces' => TRUE,
                    'detect_mime' => TRUE
                );
                $this->load->library('upload');
                $this->upload->initialize($config, TRUE);

                if (!$this->upload->do_upload('bukti_bayar')) {
                    $data['error_upload'] = $this->upload->display_errors('<div class="alert alert-danger">', '</div>');
                } else {
                    $upload = $this->upload->data();
                    $identitas = $this->pelanggan_model->get_by_id((int) $pelanggan['id']);
                    $nama_pembayar = $identitas && !empty($identitas['nama']) ? $identitas['nama'] : 'Pelanggan';

                    $payload = array(
                        'pesanan_id' => (int) $pesanan_id,
                        'nama_pembayar' => $nama_pembayar,
                        'total_bayar' => $total,
                        'bukti_bayar' => $upload['file_name'],
                        'status' => 'Bayar'
                    );

                    $saved = $pembayaran
                        ? $this->pembayaran_model->update($pembayaran['id_pembayaran'], $payload)
                        : $this->pembayaran_model->insert($payload);

                    if ($saved) {
                        $this->session->set_flashdata('message', 'Bukti pembayaran berhasil diunggah.');
                        redirect('pembayaran/' . (int) $pesanan_id);
                        return;
                    }
                    @unlink($upload['full_path']);
                    $data['error_upload'] = '<div class="alert alert-danger">Gagal menyimpan data pembayaran ke database.</div>';
                }
            }
        }

        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/pembayaran', $data);
        $this->load->view('ecom/template/footer');
    }
}
