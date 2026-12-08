<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('Pesanan_model', 'pesanan_model');
        $this->load->model('Pesanan_produk_model', 'pesanan_produk_model');
        $this->load->model('Pembayaran_model', 'pembayaran_model');
    }

    public function index()
    {
        $orders = $this->pesanan_model->get_all_psnpel();
        foreach ($orders as &$order) {
            $order['items'] = $this->pesanan_produk_model->get_detailpesanan($order['id_pesanan']);
            $payment = $this->pembayaran_model->get_by_pesanan($order['id_pesanan']);
            $order['status_pembayaran'] = $payment ? $payment['status'] : 'Menunggu Pembayaran';
            $order['total_bayar'] = $payment ? (int) $payment['total_bayar'] : (int) $order['total'];
        }
        unset($order);

        $data['title'] = 'Daftar Pesanan';
        $data['list_pesanan'] = $orders;
        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function cetak_struk($id_pesanan = null)
    {
        if ($id_pesanan === null || !ctype_digit((string) $id_pesanan) || (int) $id_pesanan < 1) {
            show_404();
            return;
        }

        $order = $this->pesanan_model->get_by_id((int) $id_pesanan);
        if (!$order) {
            show_404();
            return;
        }

        $customer = $this->db->where('id_pelanggan', (int) $order['pelanggan_id'])
            ->get('pelanggan')->row_array();
        $payment = $this->pembayaran_model->get_by_pesanan((int) $id_pesanan);

        $data = array(
            'title' => 'Struk Pesanan #' . (int) $id_pesanan,
            'pesanan' => $order,
            'pelanggan' => $customer,
            'items' => $this->pesanan_produk_model->get_detailpesanan((int) $id_pesanan),
            'pembayaran' => $payment
        );

        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/cetak_struk', $data);
        $this->load->view('administrator/templates/footer');
    }
}
