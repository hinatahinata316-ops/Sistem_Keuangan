<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Piutang extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        $this->load->model('Piutang_model');
    }

    public function index()
    {
        $data['title'] = 'Data Piutang';
        $data['piutang'] = $this->Piutang_model->get_all();
        $data['total_piutang'] = $this->Piutang_model->total_piutang();
        $data['belum_lunas'] = $this->Piutang_model->jumlah_belum_lunas();
        $data['lunas'] = $this->Piutang_model->jumlah_lunas();

        $this->load->view('piutang/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Piutang';
        $this->load->view('piutang/tambah', $data);
    }

    public function simpan()
    {
        $nama = trim((string) $this->input->post('nama_pelanggan', true));
        $total = (float) $this->input->post('total_piutang');
        $dibayar = (float) $this->input->post('sudah_dibayar');

        if ($nama === '' || $total <= 0 || $dibayar < 0 || $dibayar > $total) {
            $this->session->set_flashdata(
                'error',
                'Data piutang tidak valid.'
            );
            redirect('piutang/tambah');
            return;
        }

        $no_piutang = trim((string) $this->input->post('no_piutang', true));

        if ($no_piutang === '') {
            $no_piutang = 'P-' . date('YmdHis') .
                '-' . strtoupper(substr(uniqid(), -4));
        }

        if ($this->Piutang_model->no_piutang_ada($no_piutang)) {
            $this->session->set_flashdata(
                'error',
                'Nomor piutang sudah digunakan.'
            );
            redirect('piutang/tambah');
            return;
        }

        $sisa = $total - $dibayar;

        $data = [
            'no_piutang'    => $no_piutang,
            'nama_pelanggan'=> $nama,
            'tanggal'       => $this->input->post('tanggal')
                ?: date('Y-m-d'),
            'jatuh_tempo'   => $this->input->post('jatuh_tempo') ?: null,
            'total_piutang' => $total,
            'sudah_dibayar' => $dibayar,
            'sisa_piutang'  => $sisa,
            'status'        => $sisa <= 0 ? 'Lunas' : 'Belum Lunas',
            'keterangan'    => $this->input->post('keterangan', true)
        ];

        if ($this->Piutang_model->tambah($data)) {
            $this->session->set_flashdata('success', 'Piutang berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan piutang.');
        }

        redirect('piutang');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Piutang';
        $data['piutang'] = $this->Piutang_model->get_by_id($id);

        if (!$data['piutang']) {
            show_404();
        }

        $this->load->view('piutang/edit', $data);
    }

    public function update($id)
    {
        $piutang = $this->Piutang_model->get_by_id($id);

        if (!$piutang) {
            show_404();
        }

        // Piutang dari transaksi penjualan tidak boleh mengubah
        // nominal pembayaran secara manual agar riwayat tetap konsisten.
        if (!empty($piutang->id_transaksi)) {
            $this->session->set_flashdata(
                'error',
                'Piutang dari transaksi penjualan dikelola melalui pembayaran piutang.'
            );
            redirect('piutang');
            return;
        }

        $nama = trim((string) $this->input->post('nama_pelanggan', true));
        $total = (float) $this->input->post('total_piutang');
        $dibayar = (float) $this->input->post('sudah_dibayar');

        if ($nama === '' || $total <= 0 || $dibayar < 0 || $dibayar > $total) {
            $this->session->set_flashdata('error', 'Data piutang tidak valid.');
            redirect('piutang/edit/' . $id);
            return;
        }

        $no_piutang = trim((string) $this->input->post('no_piutang', true));

        if ($this->Piutang_model->no_piutang_ada($no_piutang, $id)) {
            $this->session->set_flashdata('error', 'Nomor piutang sudah digunakan.');
            redirect('piutang/edit/' . $id);
            return;
        }

        $sisa = $total - $dibayar;

        $data = [
            'no_piutang'    => $no_piutang,
            'nama_pelanggan'=> $nama,
            'tanggal'       => $this->input->post('tanggal'),
            'jatuh_tempo'   => $this->input->post('jatuh_tempo') ?: null,
            'total_piutang' => $total,
            'sudah_dibayar' => $dibayar,
            'sisa_piutang'  => $sisa,
            'status'        => $sisa <= 0 ? 'Lunas' : 'Belum Lunas',
            'keterangan'    => $this->input->post('keterangan', true)
        ];

        if ($this->Piutang_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Piutang berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui piutang.');
        }

        redirect('piutang');
    }

    public function bayar($id)
    {
        $data['title'] = 'Pembayaran Piutang';
        $data['piutang'] = $this->Piutang_model->get_by_id($id);

        if (!$data['piutang']) {
            show_404();
        }

        $data['riwayat'] = $this->Piutang_model
            ->get_riwayat_pembayaran($id);

        $this->load->view('piutang/bayar', $data);
    }

    public function proses_bayar($id)
    {
        $jumlah = (float) $this->input->post('jumlah_bayar');
        $keterangan = $this->input->post('keterangan', true);

        $hasil = $this->Piutang_model->proses_pembayaran(
            $id,
            $jumlah,
            $keterangan
        );

        $this->session->set_flashdata(
            $hasil['status'] ? 'success' : 'error',
            $hasil['message']
        );

        redirect('piutang');
    }

    public function hapus($id)
    {
        $piutang = $this->Piutang_model->get_by_id($id);

        if (!$piutang) {
            show_404();
        }

        // Jangan hapus piutang otomatis yang berasal dari penjualan.
        // Pembatalan penjualan harus ditangani melalui pembatalan transaksi.
        if (!empty($piutang->id_transaksi)) {
            $this->session->set_flashdata(
                'error',
                'Piutang dari transaksi penjualan tidak dapat dihapus langsung.'
            );
            redirect('piutang');
            return;
        }

        if ($this->Piutang_model->hapus($id)) {
            $this->session->set_flashdata('success', 'Piutang berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus piutang.');
        }

        redirect('piutang');
    }
}