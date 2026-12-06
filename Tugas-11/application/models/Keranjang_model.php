<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_model extends CI_Model
{
    private $table = 'keranjang';

    public function get_by_pelanggan($pelanggan_id)
    {
        return $this->db->get_where($this->table, array(
            'pelanggan_id' => (int) $pelanggan_id
        ))->row_array();
    }

    public function get_or_create($pelanggan_id)
    {
        $keranjang = $this->get_by_pelanggan($pelanggan_id);
        if ($keranjang) {
            return $keranjang;
        }

        $this->db->insert($this->table, array(
            'pelanggan_id' => (int) $pelanggan_id,
            'total' => 0
        ));

        if (!$this->db->affected_rows()) {
            return false;
        }

        return $this->get_by_pelanggan($pelanggan_id);
    }

    public function get_by_id($id_keranjang)
    {
        return $this->db->get_where($this->table, array(
            'id_keranjang' => (int) $id_keranjang
        ))->row_array();
    }

    public function update_total($id_keranjang, $total)
    {
        $this->db->where('id_keranjang', (int) $id_keranjang);
        return $this->db->update($this->table, array(
            'total' => max(0, (int) $total)
        ));
    }

    public function hapus($id_keranjang)
    {
        return $this->db->delete($this->table, array(
            'id_keranjang' => (int) $id_keranjang
        ));
    }
}
