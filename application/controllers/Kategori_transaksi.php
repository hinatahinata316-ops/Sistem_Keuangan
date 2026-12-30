<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_transaksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Load model
        $this->load->model('Kategori_transaksi_model');

        // Load database
        $this->load->database();

        // Load session
        $this->load->library('session');

        // Cek apakah sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    // =========================================================
    // HALAMAN UTAMA
    // =========================================================

    public function index()
    {
        $data['title'] = 'Kategori Transaksi';
        $data['kategori'] = $this->Kategori_transaksi_model->get_all();

        // Data user
        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');

        $this->load->view('kategori_transaksi/index', $data);
    }

    // =========================================================
    // TAMBAH KATEGORI
    // =========================================================

    public function tambah()
    {
        $data['title'] = 'Tambah Kategori Transaksi';

        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');

        $this->load->view('kategori_transaksi/tambah', $data);
    }

    // =========================================================
    // PROSES SIMPAN
    // =========================================================

    public function simpan()
    {
        $nama_kategori = trim($this->input->post('nama_kategori'));
        $jenis         = $this->input->post('jenis');
        $keterangan    = trim($this->input->post('keterangan'));

        // Validasi nama
        if ($nama_kategori == '') {
            $this->session->set_flashdata(
                'error',
                'Nama kategori wajib diisi!'
            );

            redirect('kategori_transaksi/tambah');
            return;
        }

        // Validasi jenis
        if ($jenis != 'pemasukan' && $jenis != 'pengeluaran') {
            $this->session->set_flashdata(
                'error',
                'Jenis transaksi tidak valid!'
            );

            redirect('kategori_transaksi/tambah');
            return;
        }

        // Cek kategori sudah ada
        $cek = $this->Kategori_transaksi_model
                    ->cek_nama($nama_kategori);

        if ($cek > 0) {
            $this->session->set_flashdata(
                'error',
                'Nama kategori sudah digunakan!'
            );

            redirect('kategori_transaksi/tambah');
            return;
        }

        $data = [
            'nama_kategori' => $nama_kategori,
            'jenis'         => $jenis,
            'keterangan'    => $keterangan
        ];

        $simpan = $this->Kategori_transaksi_model->insert($data);

        if ($simpan) {

            $this->session->set_flashdata(
                'success',
                'Kategori transaksi berhasil ditambahkan!'
            );

        } else {

            $this->session->set_flashdata(
                'error',
                'Kategori transaksi gagal ditambahkan!'
            );
        }

        redirect('kategori_transaksi');
    }

    // =========================================================
    // EDIT KATEGORI
    // =========================================================

    public function edit($id)
    {
        $kategori = $this->Kategori_transaksi_model
                         ->get_by_id($id);

        if (!$kategori) {

            $this->session->set_flashdata(
                'error',
                'Data kategori tidak ditemukan!'
            );

            redirect('kategori_transaksi');
            return;
        }

        $data['title'] = 'Edit Kategori Transaksi';
        $data['kategori'] = $kategori;

        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');

        $this->load->view(
            'kategori_transaksi/edit',
            $data
        );
    }

    // =========================================================
    // PROSES UPDATE
    // =========================================================

    public function update($id)
    {
        $kategori = $this->Kategori_transaksi_model
                         ->get_by_id($id);

        if (!$kategori) {

            $this->session->set_flashdata(
                'error',
                'Data kategori tidak ditemukan!'
            );

            redirect('kategori_transaksi');
            return;
        }

        $nama_kategori = trim($this->input->post('nama_kategori'));
        $jenis         = $this->input->post('jenis');
        $keterangan    = trim($this->input->post('keterangan'));

        // Validasi nama
        if ($nama_kategori == '') {

            $this->session->set_flashdata(
                'error',
                'Nama kategori wajib diisi!'
            );

            redirect('kategori_transaksi/edit/' . $id);
            return;
        }

        // Validasi jenis
        if ($jenis != 'pemasukan' && $jenis != 'pengeluaran') {

            $this->session->set_flashdata(
                'error',
                'Jenis transaksi tidak valid!'
            );

            redirect('kategori_transaksi/edit/' . $id);
            return;
        }

        // Cek nama kategori
        $cek = $this->Kategori_transaksi_model
                    ->cek_nama($nama_kategori, $id);

        if ($cek > 0) {

            $this->session->set_flashdata(
                'error',
                'Nama kategori sudah digunakan!'
            );

            redirect('kategori_transaksi/edit/' . $id);
            return;
        }

        $data = [
            'nama_kategori' => $nama_kategori,
            'jenis'         => $jenis,
            'keterangan'    => $keterangan
        ];

        $update = $this->Kategori_transaksi_model
                       ->update($id, $data);

        if ($update) {

            $this->session->set_flashdata(
                'success',
                'Kategori transaksi berhasil diperbarui!'
            );

        } else {

            $this->session->set_flashdata(
                'error',
                'Kategori transaksi gagal diperbarui!'
            );
        }

        redirect('kategori_transaksi');
    }

    // =========================================================
    // HAPUS
    // =========================================================

    public function hapus($id)
    {
        $kategori = $this->Kategori_transaksi_model
                         ->get_by_id($id);

        if (!$kategori) {

            $this->session->set_flashdata(
                'error',
                'Data kategori tidak ditemukan!'
            );

            redirect('kategori_transaksi');
            return;
        }

        $hapus = $this->Kategori_transaksi_model
                      ->delete($id);

        if ($hapus) {

            $this->session->set_flashdata(
                'success',
                'Kategori transaksi berhasil dihapus!'

            );

        } else {

            $this->session->set_flashdata(
                'error',
                'Kategori transaksi gagal dihapus!'
            );
        }

        redirect('kategori_transaksi');
    }
}