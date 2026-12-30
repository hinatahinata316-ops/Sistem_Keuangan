<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_model extends CI_Model
{
    private $table = 'barang';

    // =========================================================
    // AMBIL SEMUA BARANG
    // =========================================================
    public function get_all()
    {
        return $this->db
            ->order_by('id_barang', 'DESC')
            ->get($this->table)
            ->result();
    }

    // =========================================================
    // AMBIL BARANG BERDASARKAN ID
    // =========================================================
    public function get_by_id($id)
    {
        return $this->db
            ->where('id_barang', $id)
            ->get($this->table)
            ->row();
    }

    // =========================================================
    // AMBIL BARANG BERDASARKAN BARCODE
    // =========================================================
    public function get_by_kode($kode_barang)
    {
        return $this->db
            ->where(
                'kode_barang',
                $kode_barang
            )
            ->get($this->table)
            ->row();
    }

    // =========================================================
    // TAMBAH BARANG
    // =========================================================
    public function insert($data)
    {
        return $this->db->insert(
            $this->table,
            $data
        );
    }

    // =========================================================
    // UPDATE BARANG
    // =========================================================
    public function update($id, $data)
    {
        return $this->db
            ->where(
                'id_barang',
                $id
            )
            ->update(
                $this->table,
                $data
            );
    }

    // =========================================================
    // HAPUS BARANG
    // =========================================================
    public function delete($id)
    {
        return $this->db
            ->where(
                'id_barang',
                $id
            )
            ->delete($this->table);
    }

    // =========================================================
    // CEK BARCODE
    // =========================================================
    public function cek_kode(
        $kode_barang,
        $id_barang = null
    )
    {
        $this->db->where(
            'kode_barang',
            $kode_barang
        );

        if ($id_barang !== null) {

            $this->db->where(
                'id_barang !=',
                $id_barang
            );
        }

        return $this->db
            ->get($this->table)
            ->num_rows();
    }
}