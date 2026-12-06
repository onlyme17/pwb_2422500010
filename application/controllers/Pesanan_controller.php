<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller
{
    private $pelanggan;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pesanan_model', 'pesanan_model');
        $this->load->model('Pesanan_produk_model', 'pesanan_produk_model');
        $this->pelanggan = $this->session->userdata('pelanggan_login');
    }

    private function wajib_login()
    {
        if (!$this->pelanggan || empty($this->pelanggan['id'])) {
            $this->session->set_flashdata('message', 'Silakan login untuk melihat pesanan.');
            redirect('login');
            return false;
        }
        return true;
    }

    private function render($view, $data)
    {
        $data['title'] = isset($data['title']) ? $data['title'] : 'Histori Pesanan';
        $data['pelanggan_login'] = $this->pelanggan;
        $this->load->view('ecom/template/header', $data);
        $this->load->view($view, $data);
        $this->load->view('ecom/template/footer');
    }

    public function index()
    {
        if (!$this->wajib_login()) return;

        $pesanan = $this->pesanan_model->get_by_pelanggan($this->pelanggan['id']);
        foreach ($pesanan as &$order) {
            // Detail selalu diambil dengan foreign key pesanan_id, sehingga
            // produk dari transaksi lain tidak mungkin tercampur.
            $order['produk'] = $this->pesanan_produk_model->get_by_id_pesanan($order['id_pesanan']);
            $order['jumlah_jenis_produk'] = count($order['produk']);
        }
        unset($order);

        $this->render('ecom/pesanan', array(
            'title' => 'Histori Pesanan',
            'pesanan' => $pesanan
        ));
    }

    public function detail($id_pesanan = 0)
    {
        if (!$this->wajib_login()) return;

        $order = $this->pesanan_model->get_by_id_pelanggan($id_pesanan, $this->pelanggan['id']);
        if (!$order) {
            show_404();
            return;
        }

        $order['produk'] = $this->pesanan_produk_model->get_by_id_pesanan($order['id_pesanan']);
        $this->render('ecom/pesanan_detail', array(
            'title' => 'Detail Pesanan #' . (int) $order['id_pesanan'],
            'order' => $order
        ));
    }
}
