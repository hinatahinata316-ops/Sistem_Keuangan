
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran_model extends CI_Model
{
    private $table = 'pengeluaran';
    private $kategori_table = 'kategori_transaksi';

    // Mengambil seluruh data pengeluaran
    public function get_all()
    {
        return $this->db
            ->select('pengeluaran.*, kategori_transaksi.nama_kategori')
            ->from($this->table)
            ->join(
                $this->kategori_table,
                'kategori_transaksi.id_kategori = pengeluaran.id_kategori',
                'left'
            )
            ->order_by('pengeluaran.tanggal', 'DESC')
            ->get()
            ->result();
    }

    // Mengambil kategori khusus pengeluaran
    public function get_kategori()
    {
        return $this->db
            ->where('jenis', 'pengeluaran')
            ->order_by('nama_kategori', 'ASC')
            ->get($this->kategori_table)
            ->result();
    }

    // Memeriksa apakah kategori benar-benar kategori pengeluaran
    public function kategori_valid($id_kategori)
    {
        return $this->db
            ->where('id_kategori', $id_kategori)
            ->where('jenis', 'pengeluaran')
            ->count_all_results($this->kategori_table) > 0;
    }

    // Mengambil data pengeluaran berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
            ->where('id_pengeluaran', $id)
            ->get($this->table)
            ->row();
    }

    // Menyimpan data pengeluaran
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Menghapus data pengeluaran
    public function delete($id)
    {
        return $this->db
            ->where('id_pengeluaran', $id)
            ->delete($this->table);
    }
}
