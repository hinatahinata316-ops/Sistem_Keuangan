
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        $this->load->model('Laporan_model');
        $this->load->library('form_validation');
    }

    // =====================================================
    // VALIDASI TANGGAL
    // =====================================================

    private function validasi_tanggal($tanggal)
    {
        if (empty($tanggal)) {
            return false;
        }

        $date = DateTime::createFromFormat('!Y-m-d', $tanggal);

        return $date && $date->format('Y-m-d') === $tanggal;
    }

    // =====================================================
    // DATA USER
    // =====================================================

    private function data_user()
    {
        return array(
            'nama'     => $this->session->userdata('nama'),
            'username' => $this->session->userdata('username'),
            'role'     => $this->session->userdata('role')
        );
    }

    // =====================================================
    // LAPORAN LABA RUGI
    // =====================================================

    public function laba_rugi()
    {
        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_akhir = $this->input->get('tanggal_akhir');

        if (!$this->validasi_tanggal($tanggal_mulai)) {
            $tanggal_mulai = date('Y-m-01');
        }

        if (!$this->validasi_tanggal($tanggal_akhir)) {
            $tanggal_akhir = date('Y-m-t');
        }

        if ($tanggal_mulai > $tanggal_akhir) {
            $sementara = $tanggal_mulai;
            $tanggal_mulai = $tanggal_akhir;
            $tanggal_akhir = $sementara;
        }

        $data['transaksi'] =
            $this->Laporan_model->get_transaksi_laba_rugi(
                $tanggal_mulai,
                $tanggal_akhir
            );

        $data['total_pemasukan'] =
            $this->Laporan_model->total_pemasukan(
                $tanggal_mulai,
                $tanggal_akhir
            );

        $data['hpp'] =
            $this->Laporan_model->hitung_hpp(
                $tanggal_mulai,
                $tanggal_akhir
            );

        $data['laba_kotor'] =
            $data['total_pemasukan'] - $data['hpp'];

        $data['total_pengeluaran'] =
            $this->Laporan_model->total_pengeluaran(
                $tanggal_mulai,
                $tanggal_akhir
            );

        $data['laba_rugi'] =
            $data['laba_kotor'] - $data['total_pengeluaran'];

        $data = array_merge($data, $this->data_user());

        $data['title'] = 'Laporan Laba Rugi';
        $data['tanggal_mulai'] = $tanggal_mulai;
        $data['tanggal_akhir'] = $tanggal_akhir;

        $this->load->view('laporan/laba_rugi', $data);
    }

    // =====================================================
    // LAPORAN ARUS KAS
    // =====================================================

    public function arus_kas()
    {
        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_akhir = $this->input->get('tanggal_akhir');

        if (!$this->validasi_tanggal($tanggal_mulai)) {
            $tanggal_mulai = date('Y-m-01');
        }

        if (!$this->validasi_tanggal($tanggal_akhir)) {
            $tanggal_akhir = date('Y-m-t');
        }

        if ($tanggal_mulai > $tanggal_akhir) {
            $sementara = $tanggal_mulai;
            $tanggal_mulai = $tanggal_akhir;
            $tanggal_akhir = $sementara;
        }

        $data['arus_kas'] =
            $this->Laporan_model->get_arus_kas(
                $tanggal_mulai,
                $tanggal_akhir
            );

        $data['total_uang_masuk'] =
            $this->Laporan_model->total_uang_masuk(
                $tanggal_mulai,
                $tanggal_akhir
            );

        $data['total_uang_keluar'] =
            $this->Laporan_model->total_uang_keluar(
                $tanggal_mulai,
                $tanggal_akhir
            );

        $data['arus_kas_bersih'] =
            $data['total_uang_masuk'] -
            $data['total_uang_keluar'];

        $data = array_merge($data, $this->data_user());

        $data['title'] = 'Laporan Arus Kas';
        $data['tanggal_mulai'] = $tanggal_mulai;
        $data['tanggal_akhir'] = $tanggal_akhir;

        $this->load->view('laporan/arus_kas', $data);
    }

    // =====================================================
    // LAPORAN NERACA
    // =====================================================

    public function neraca()
    {
        $tanggal_akhir = $this->input->get('tanggal_akhir');

        if (!$this->validasi_tanggal($tanggal_akhir)) {
            $tanggal_akhir = date('Y-m-d');
        }

        // ASET
        $data['kas'] =
            $this->Laporan_model->neraca_kas($tanggal_akhir);

        $data['piutang'] =
            $this->Laporan_model->neraca_piutang($tanggal_akhir);

        $data['persediaan'] =
            $this->Laporan_model->neraca_persediaan($tanggal_akhir);

        $data['total_aset'] =
            $data['kas'] +
            $data['piutang'] +
            $data['persediaan'];

        // KEWAJIBAN
        $data['kewajiban'] =
            $this->Laporan_model->neraca_kewajiban($tanggal_akhir);

        // MODAL PEMILIK
        $data['modal'] =
            $this->Laporan_model->neraca_modal_awal($tanggal_akhir);

        // Nilai modal awal untuk isian formulir
        $data['modal_awal_input'] =
            $this->Laporan_model->get_modal_awal();

        // LABA / RUGI KUMULATIF
        $data['laba_rugi'] =
            $this->Laporan_model->laba_rugi_sampai_tanggal(
                $tanggal_akhir
            );

        // TOTAL PASIVA
        $data['total_pasiva'] =
            $data['kewajiban'] +
            $data['modal'] +
            $data['laba_rugi'];

        // SELISIH NERACA
        $data['selisih'] =
            $data['total_aset'] -
            $data['total_pasiva'];

        $data = array_merge($data, $this->data_user());

        $data['title'] = 'Laporan Neraca';
        $data['tanggal_akhir'] = $tanggal_akhir;

        $this->load->view('laporan/neraca', $data);
    }

    // =====================================================
    // UPDATE MODAL PEMILIK
    // =====================================================

    public function update_modal()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $this->form_validation->set_rules(
            'modal_awal',
            'Modal Pemilik',
            'required|numeric|greater_than_equal_to[0]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'error',
                'Nominal modal tidak valid.'
            );

            redirect('laporan/neraca');
            return;
        }

        $nominal = (float) $this->input->post('modal_awal');

        $hasil = $this->Laporan_model->update_modal_awal($nominal);

        if ($hasil) {
            $this->session->set_flashdata(
                'success',
                'Modal Pemilik berhasil diperbarui.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Modal gagal diperbarui. Periksa data saldo awal.'
            );
        }

        redirect('laporan/neraca');
    }
}
