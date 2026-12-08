<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_produk_model extends CI_Model
{
    private $table = 'pesanan_produk';

    public function get_detailpesanan($id_pesanan)
    {
        return $this->get_by_id_pesanan($id_pesanan);
    }

    public function tambah($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function get_by_id_pesanan($id_pesanan)
    {
        $this->db->select(
            'pp.id, pp.pesanan_id, pp.produk_id, pp.jumlah, pp.harga,
             p.nama AS nama_produk,
             (pp.harga * pp.jumlah) AS subtotal,
             (SELECT pg.nama_gambar FROM produk_gambar pg
                WHERE pg.produk_id = pp.produk_id
                ORDER BY pg.id_gambar ASC LIMIT 1) AS gambar',
            false
        );
        $this->db->from($this->table . ' pp');
        $this->db->join('produk p', 'p.id_produk = pp.produk_id', 'left');
        $this->db->where('pp.pesanan_id', (int) $id_pesanan);
        $this->db->order_by('pp.id', 'ASC');
        return $this->db->get()->result_array();
    }
}
