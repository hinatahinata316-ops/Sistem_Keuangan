<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_transaksi_model extends CI_Model
{
    private $table = 'kategori_transaksi';

    public function __construct()
    {
        parent::__construct();
    }

    // Ambil semua kategori
    public function get_all()
    {
        return $this->db
            ->order_by('id_kategori', 'DESC')
            ->get($this->table)
            ->result();
    }

    // Ambil satu kategori berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
            ->where('id_kategori', $id)
            ->get($this->table)
            ->row();
    }

    // Tambah kategori
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Update kategori
    public function update($id, $data)
    {
        return $this->db
            ->where('id_kategori', $id)
            ->update($this->table, $data);
    }

    // Hapus kategori
    public function delete($id)
    {
        return $this->db
            ->where('id_kategori', $id)
            ->delete($this->table);
    }

    // Cek nama kategori
    public function cek_nama($nama, $id = null)
    {
        $this->db->where('nama_kategori', $nama);

        if ($id != null) {
            $this->db->where('id_kategori !=', $id);
        }

        return $this->db->get($this->table)->num_rows();
    }
}