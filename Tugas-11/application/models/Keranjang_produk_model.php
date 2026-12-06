<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_produk_model extends CI_Model
{
    private $table = 'keranjang_produk';

    public function get_all()
    {
        return $this->db->get($this->table)->result_array();
    }

    public function get_by_keranjang($keranjang_id)
    {
        $this->db->select('kp.id_keranjang_produk, kp.keranjang_id, kp.produk_id, kp.jumlah,
                           p.nama, p.harga, p.stok,
                           (p.harga * kp.jumlah) AS subtotal', false);
        $this->db->from($this->table . ' kp');
        $this->db->join('produk p', 'p.id_produk = kp.produk_id', 'inner');
        $this->db->where('kp.keranjang_id', (int) $keranjang_id);
        $this->db->order_by('kp.id_keranjang_produk', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_by_produk($keranjang_id, $produk_id)
    {
        return $this->db->get_where($this->table, array(
            'keranjang_id' => (int) $keranjang_id,
            'produk_id' => (int) $produk_id
        ))->row_array();
    }

    public function get_by_id($id_keranjang_produk)
    {
        return $this->db->get_where($this->table, array(
            'id_keranjang_produk' => (int) $id_keranjang_produk
        ))->row_array();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->table, $data)
            ? $this->db->insert_id()
            : false;
    }

    public function ubah($data, $id_keranjang_produk)
    {
        $this->db->where('id_keranjang_produk', (int) $id_keranjang_produk);
        return $this->db->update($this->table, $data);
    }

    public function hapus($id_keranjang_produk)
    {
        return $this->db->delete($this->table, array(
            'id_keranjang_produk' => (int) $id_keranjang_produk
        ));
    }

    public function hapus_semua($keranjang_id)
    {
        return $this->db->delete($this->table, array(
            'keranjang_id' => (int) $keranjang_id
        ));
    }
}
