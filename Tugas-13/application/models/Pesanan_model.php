<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{
    private $table = 'pesanan';

    public function get_by_pelanggan($pelanggan_id)
    {
        return $this->db->where('pelanggan_id', (int) $pelanggan_id)
            ->order_by('id_pesanan', 'DESC')->get($this->table)->result_array();
    }

    public function get_by_id_pelanggan($id_pesanan, $pelanggan_id)
    {
        return $this->db->where('id_pesanan', (int) $id_pesanan)
            ->where('pelanggan_id', (int) $pelanggan_id)
            ->get($this->table)->row_array();
    }

    public function get_by_id($id_pesanan)
    {
        return $this->db->where('id_pesanan', (int) $id_pesanan)
            ->get($this->table)->row_array();
    }

    // Disesuaikan dengan SQL proyek: nama_pelanggan dan telp_pelanggan.
    public function get_all_psnpel()
    {
        $query = $this->db
            ->select('pesanan.*, pesanan.tanggal AS tanggal_pesanan,
                pelanggan.nama_pelanggan AS nama_pelanggan,
                pelanggan.email AS email, pelanggan.alamat AS alamat,
                pelanggan.telp_pelanggan AS telp_pelanggan,
                pelanggan.kota AS kota', false)
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.pelanggan_id', 'left')
            ->order_by('pesanan.tanggal', 'DESC')
            ->get();

        if ($query === false) {
            log_message('error', 'Pesanan_model::get_all_psnpel gagal: ' . $this->db->last_query());
            return array();
        }
        return $query->result_array();
    }
}
