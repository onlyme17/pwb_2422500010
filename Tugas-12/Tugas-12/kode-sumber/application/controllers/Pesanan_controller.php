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

    public function index()
    {
        if (!$this->wajib_login()) return;

        $daftar_pesanan = $this->pesanan_model->get_by_pelanggan($this->pelanggan['id']);
        foreach ($daftar_pesanan as &$pesanan) {
            // Setiap kelompok diambil berdasarkan id_pesanan agar transaksi tidak tercampur.
            $pesanan['produk'] = $this->pesanan_produk_model->get_by_pesanan($pesanan['id_pesanan']);
        }
        unset($pesanan);

        $data = array(
            'title' => 'Histori Pesanan',
            'pelanggan_login' => $this->pelanggan,
            'daftar_pesanan' => $daftar_pesanan
        );
        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }

    public function detail($id_pesanan = 0)
    {
        if (!$this->wajib_login()) return;
        $pesanan = $this->pesanan_model->get_by_id_pelanggan($id_pesanan, $this->pelanggan['id']);
        if (!$pesanan) {
            show_404();
            return;
        }
        $pesanan['produk'] = $this->pesanan_produk_model->get_by_pesanan($pesanan['id_pesanan']);
        $data = array(
            'title' => 'Detail Pesanan #' . (int) $pesanan['id_pesanan'],
            'pelanggan_login' => $this->pelanggan,
            'pesanan' => $pesanan
        );
        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/pesanan_detail', $data);
        $this->load->view('ecom/template/footer');
    }
}
