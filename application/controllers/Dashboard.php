
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // =========================================
        // CEK LOGIN
        // =========================================
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Dashboard';

        $data['nama'] = $this->session->userdata('nama') ?: 'Administrator';
        $data['role'] = $this->session->userdata('role') ?: 'Admin';

        // =========================================
        // TOTAL PEMASUKAN PENJUALAN
        // Menghitung seluruh nilai transaksi
        // Termasuk transaksi tunai dan kredit
        // =========================================

        $penjualan = $this->db
            ->select('COALESCE(SUM(total), 0) AS total', false)
            ->get('transaksi')
            ->row();

        $data['total_pemasukan'] = $penjualan
            ? (float) $penjualan->total
            : 0;


        // =========================================
        // TOTAL PENGELUARAN
        // =========================================

        $data['total_pengeluaran'] = 0;

        if (
            $this->db->table_exists('pengeluaran') &&
            $this->db->field_exists('nominal', 'pengeluaran')
        ) {
            $pengeluaran = $this->db
                ->select_sum('nominal', 'total')
                ->get('pengeluaran')
                ->row();

            $data['total_pengeluaran'] = $pengeluaran &&
                $pengeluaran->total !== null
                ? (float) $pengeluaran->total
                : 0;
        }


        // =========================================
        // LABA / RUGI SEMENTARA
        // Pemasukan penjualan dikurangi pengeluaran
        // =========================================

        $data['laba_rugi'] =
            $data['total_pemasukan'] -
            $data['total_pengeluaran'];


        // =========================================
        // TOTAL PIUTANG BELUM LUNAS
        // =========================================

        $data['total_piutang'] = 0;

        if (
            $this->db->table_exists('piutang') &&
            $this->db->field_exists('sisa_piutang', 'piutang')
        ) {
            $piutang = $this->db
                ->select_sum('sisa_piutang', 'total')
                ->where('status', 'Belum Lunas')
                ->get('piutang')
                ->row();

            $data['total_piutang'] = $piutang &&
                $piutang->total !== null
                ? (float) $piutang->total
                : 0;
        }


        // =========================================
        // DATA GRAFIK BULANAN
        // =========================================

        $data['grafik_bulan'] = [];
        $data['grafik_pemasukan'] = [];
        $data['grafik_pengeluaran'] = [];

        $tahun = date('Y');

        for ($bulan = 1; $bulan <= 12; $bulan++) {

            // -------------------------------------
            // NAMA BULAN
            // -------------------------------------

            $data['grafik_bulan'][] = date(
                'M',
                mktime(0, 0, 0, $bulan, 1, $tahun)
            );


            // -------------------------------------
            // PEMASUKAN BULANAN
            // Menggunakan seluruh nilai penjualan
            // Tidak menambahkan pembayaran piutang
            // -------------------------------------

            $pemasukan_bulan = $this->db
                ->query(
                    "SELECT COALESCE(SUM(total), 0) AS total
                     FROM transaksi
                     WHERE MONTH(tanggal) = ?
                     AND YEAR(tanggal) = ?",
                    [$bulan, $tahun]
                )
                ->row();

            $data['grafik_pemasukan'][] = $pemasukan_bulan
                ? (float) $pemasukan_bulan->total
                : 0;


            // -------------------------------------
            // PENGELUARAN BULANAN
            // -------------------------------------

            $pengeluaran_bulan = 0;

            if (
                $this->db->table_exists('pengeluaran') &&
                $this->db->field_exists('nominal', 'pengeluaran') &&
                $this->db->field_exists('tanggal', 'pengeluaran')
            ) {
                $row_pengeluaran = $this->db
                    ->query(
                        "SELECT COALESCE(SUM(nominal), 0) AS total
                         FROM pengeluaran
                         WHERE MONTH(tanggal) = ?
                         AND YEAR(tanggal) = ?",
                        [$bulan, $tahun]
                    )
                    ->row();

                $pengeluaran_bulan = $row_pengeluaran
                    ? (float) $row_pengeluaran->total
                    : 0;
            }

            $data['grafik_pengeluaran'][] = $pengeluaran_bulan;
        }


        // =========================================
        // TAMPILKAN DASHBOARD
        // =========================================

        $this->load->view('dashboard/index', $data);
    }
}
