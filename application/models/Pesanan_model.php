<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{
    private $table = 'pesanan';

    public function get_by_pelanggan($pelanggan_id)
    {
        return $this->db
            ->where('pelanggan_id', (int) $pelanggan_id)
            ->order_by('id_pesanan', 'DESC')
            ->get($this->table)
            ->result_array();
    }

    public function get_by_id_pelanggan($id_pesanan, $pelanggan_id)
    {
        return $this->db
            ->where('id_pesanan', (int) $id_pesanan)
            ->where('pelanggan_id', (int) $pelanggan_id)
            ->get($this->table)
            ->row_array();
    }

    public function tambah($data)
    {
        if (!$this->db->insert($this->table, $data)) {
            return false;
        }
        return (int) $this->db->insert_id();
    }
}
