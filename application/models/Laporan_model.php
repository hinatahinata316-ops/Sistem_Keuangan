
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model
{
    /*
    |--------------------------------------------------------------------------
    | SALDO AWAL DAN MODAL PEMILIK
    |--------------------------------------------------------------------------
    */

    public function get_saldo_awal()
    {
        return $this->db
            ->order_by('id_saldo', 'DESC')
            ->limit(1)
            ->get('saldo_awal')
            ->row();
    }

    public function get_modal_awal()
    {
        $saldo = $this->get_saldo_awal();

        if (!$saldo) {
            return 0;
        }

        return (float) $saldo->modal_awal;
    }

    public function neraca_modal_awal($tanggal_akhir)
    {
        $saldo = $this->get_saldo_awal();

        if (!$saldo) {
            return 0;
        }

        if ($tanggal_akhir < $saldo->tanggal_saldo) {
            return 0;
        }

        return (float) $saldo->modal_awal;
    }

    public function update_modal_awal($nominal)
    {
        $saldo = $this->get_saldo_awal();

        if (!$saldo) {
            return false;
        }

        $this->db->where('id_saldo', $saldo->id_saldo);

        return $this->db->update(
            'saldo_awal',
            array(
                'modal_awal' => $nominal
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN LABA RUGI
    |--------------------------------------------------------------------------
    */

    public function get_transaksi_laba_rugi($tanggal_mulai, $tanggal_akhir)
    {
        return $this->db
            ->where('DATE(tanggal) >=', $tanggal_mulai)
            ->where('DATE(tanggal) <=', $tanggal_akhir)
            ->order_by('tanggal', 'ASC')
            ->get('transaksi')
            ->result();
    }

    public function total_pemasukan($tanggal_mulai, $tanggal_akhir)
    {
        $this->db->select_sum('total');
        $this->db->where('DATE(tanggal) >=', $tanggal_mulai);
        $this->db->where('DATE(tanggal) <=', $tanggal_akhir);

        $query = $this->db->get('transaksi')->row();

        return (float) ($query->total ?? 0);
    }

    public function total_pengeluaran($tanggal_mulai, $tanggal_akhir)
    {
        $this->db->select_sum('nominal');
        $this->db->where('tanggal >=', $tanggal_mulai);
        $this->db->where('tanggal <=', $tanggal_akhir);

        $query = $this->db->get('pengeluaran')->row();

        return (float) ($query->nominal ?? 0);
    }

    public function hitung_hpp($tanggal_mulai, $tanggal_akhir)
    {
        $this->db->select(
            'SUM(detail_transaksi.jumlah * barang.harga_beli) AS total_hpp',
            false
        );

        $this->db->from('detail_transaksi');

        $this->db->join(
            'transaksi',
            'transaksi.id_transaksi = detail_transaksi.id_transaksi'
        );

        $this->db->join(
            'barang',
            'barang.id_barang = detail_transaksi.id_barang'
        );

        $this->db->where(
            'DATE(transaksi.tanggal) >=',
            $tanggal_mulai
        );

        $this->db->where(
            'DATE(transaksi.tanggal) <=',
            $tanggal_akhir
        );

        $query = $this->db->get()->row();

        return (float) ($query->total_hpp ?? 0);
    }

    public function laba_rugi_sampai_tanggal($tanggal_akhir)
    {
        $tanggal_awal = '2000-01-01';

        $pemasukan = $this->total_pemasukan(
            $tanggal_awal,
            $tanggal_akhir
        );

        $hpp = $this->hitung_hpp(
            $tanggal_awal,
            $tanggal_akhir
        );

        $pengeluaran = $this->total_pengeluaran(
            $tanggal_awal,
            $tanggal_akhir
        );

        return $pemasukan - $hpp - $pengeluaran;
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN ARUS KAS
    |--------------------------------------------------------------------------
    */

    public function get_arus_kas($tanggal_mulai, $tanggal_akhir)
    {
        return $this->db
            ->where('DATE(tanggal) >=', $tanggal_mulai)
            ->where('DATE(tanggal) <=', $tanggal_akhir)
            ->order_by('tanggal', 'ASC')
            ->get('transaksi')
            ->result();
    }

    public function total_uang_masuk($tanggal_mulai, $tanggal_akhir)
    {
        $total = 0;

        // 1. Pembayaran transaksi penjualan
        $this->db->select(
            'SUM(bayar - kembalian) AS total',
            false
        );

        $this->db->where('DATE(tanggal) >=', $tanggal_mulai);
        $this->db->where('DATE(tanggal) <=', $tanggal_akhir);

        $query_transaksi = $this->db
            ->get('transaksi')
            ->row();

        $total += (float) ($query_transaksi->total ?? 0);

        // 2. Pembayaran cicilan piutang
        $this->db->select_sum('jumlah_bayar');

        $this->db->where(
            'DATE(tanggal_bayar) >=',
            $tanggal_mulai
        );

        $this->db->where(
            'DATE(tanggal_bayar) <=',
            $tanggal_akhir
        );

        $query_cicilan = $this->db
            ->get('pembayaran_piutang')
            ->row();

        $total += (float) ($query_cicilan->jumlah_bayar ?? 0);

        // 3. Pembayaran awal piutang manual
        $piutang_manual = $this->db
            ->where('id_transaksi IS NULL', null, false)
            ->where('tanggal >=', $tanggal_mulai)
            ->where('tanggal <=', $tanggal_akhir)
            ->get('piutang')
            ->result();

        foreach ($piutang_manual as $p) {

            $this->db->select_sum('jumlah_bayar');

            $this->db->where(
                'id_piutang',
                $p->id_piutang
            );

            $query_semua_cicilan = $this->db
                ->get('pembayaran_piutang')
                ->row();

            $semua_cicilan = (float) (
                $query_semua_cicilan->jumlah_bayar ?? 0
            );

            $pembayaran_awal = (float) $p->sudah_dibayar
                - $semua_cicilan;

            if ($pembayaran_awal > 0) {
                $total += $pembayaran_awal;
            }
        }

        return $total;
    }

    public function total_uang_keluar($tanggal_mulai, $tanggal_akhir)
    {
        return $this->total_pengeluaran(
            $tanggal_mulai,
            $tanggal_akhir
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NERACA - KAS
    |--------------------------------------------------------------------------
    */

    public function neraca_kas($tanggal_akhir)
    {
        $tanggal_awal = '2000-01-01';

        $uang_masuk = $this->total_uang_masuk(
            $tanggal_awal,
            $tanggal_akhir
        );

        $uang_keluar = $this->total_uang_keluar(
            $tanggal_awal,
            $tanggal_akhir
        );

        return $uang_masuk - $uang_keluar;
    }

    /*
    |--------------------------------------------------------------------------
    | NERACA - PIUTANG
    |--------------------------------------------------------------------------
    */

    public function neraca_piutang($tanggal_akhir)
    {
        $total_piutang = 0;

        $daftar_piutang = $this->db
            ->where('tanggal <=', $tanggal_akhir)
            ->get('piutang')
            ->result();

        foreach ($daftar_piutang as $p) {

            $this->db->select_sum('jumlah_bayar');

            $this->db->where(
                'id_piutang',
                $p->id_piutang
            );

            $this->db->where(
                'DATE(tanggal_bayar) <=',
                $tanggal_akhir
            );

            $query_cicilan = $this->db
                ->get('pembayaran_piutang')
                ->row();

            $cicilan_sampai_tanggal = (float) (
                $query_cicilan->jumlah_bayar ?? 0
            );

            if (!empty($p->id_transaksi)) {

                $transaksi = $this->db
                    ->where(
                        'id_transaksi',
                        $p->id_transaksi
                    )
                    ->get('transaksi')
                    ->row();

                if ($transaksi) {
                    $pembayaran_awal =
                        (float) $transaksi->bayar -
                        (float) $transaksi->kembalian;
                } else {
                    $pembayaran_awal = 0;
                }

            } else {

                $this->db->select_sum('jumlah_bayar');

                $this->db->where(
                    'id_piutang',
                    $p->id_piutang
                );

                $query_semua_cicilan = $this->db
                    ->get('pembayaran_piutang')
                    ->row();

                $semua_cicilan = (float) (
                    $query_semua_cicilan->jumlah_bayar ?? 0
                );

                $pembayaran_awal =
                    (float) $p->sudah_dibayar -
                    $semua_cicilan;
            }

            $sisa = (float) $p->total_piutang
                - $pembayaran_awal
                - $cicilan_sampai_tanggal;

            if ($sisa > 0) {
                $total_piutang += $sisa;
            }
        }

        return $total_piutang;
    }

    /*
    |--------------------------------------------------------------------------
    | NERACA - PERSEDIAAN
    |--------------------------------------------------------------------------
    */

    public function neraca_persediaan($tanggal_akhir)
    {
        $this->db->select(
            'SUM(stok * harga_beli) AS total_persediaan',
            false
        );

        $query = $this->db
            ->get('barang')
            ->row();

        return (float) ($query->total_persediaan ?? 0);
    }

    /*
    |--------------------------------------------------------------------------
    | NERACA - KEWAJIBAN
    |--------------------------------------------------------------------------
    */

    public function neraca_kewajiban($tanggal_akhir)
    {
        // Belum ada tabel utang pada database.
        return 0;
    }
}
