<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model
{
    private $table = 'transaksi';

    public function simpan_transaksi($items, $bayar, $nama_pelanggan)
    {
        $this->db->trans_begin();

        try {
            $total = 0;
            $detail = [];

            if (!is_array($items) || empty($items)) {
                throw new Exception('Keranjang transaksi masih kosong.');
            }

            $bayar = (float) $bayar;
            $nama_pelanggan = trim((string) $nama_pelanggan);

            if ($bayar < 0) {
                throw new Exception('Nominal pembayaran tidak valid.');
            }

            // Ambil barang dan hitung total dari database.
            foreach ($items as $item) {
                if (
                    !isset($item['id_barang']) ||
                    !isset($item['jumlah'])
                ) {
                    throw new Exception('Data barang tidak lengkap.');
                }

                $id_barang = (int) $item['id_barang'];
                $jumlah = (int) $item['jumlah'];

                if ($id_barang <= 0 || $jumlah <= 0) {
                    throw new Exception('Jumlah atau ID barang tidak valid.');
                }

                // Lock data stok agar tidak terjadi penjualan melebihi stok.
                $barang = $this->db
                    ->query(
                        "SELECT * FROM barang WHERE id_barang = ? FOR UPDATE",
                        [$id_barang]
                    )
                    ->row();

                if (!$barang) {
                    throw new Exception('Barang tidak ditemukan.');
                }

                if ((int) $barang->stok < $jumlah) {
                    throw new Exception(
                        'Stok ' . $barang->nama_barang .
                        ' tidak mencukupi. Stok tersedia: ' . $barang->stok
                    );
                }

                $harga = (float) $barang->harga_jual;
                $subtotal = $harga * $jumlah;
                $total += $subtotal;

                $detail[] = [
                    'id_barang'   => $barang->id_barang,
                    'kode_barang' => $barang->kode_barang,
                    'nama_barang' => $barang->nama_barang,
                    'harga'       => $harga,
                    'jumlah'      => $jumlah,
                    'subtotal'    => $subtotal
                ];
            }

            if ($total <= 0) {
                throw new Exception('Total transaksi tidak boleh Rp 0.');
            }

            if ($bayar > $total) {
                // Pembayaran tunai: uang yang diterima lebih besar dari total.
                $kembalian = $bayar - $total;
                $pembayaran_awal = $total;
            } else {
                // Pembayaran pas atau kredit sebagian/penuh.
                $kembalian = 0;
                $pembayaran_awal = $bayar;
            }

            $sisa_piutang = $total - $pembayaran_awal;

            // Jika ada sisa tagihan, nama pelanggan wajib diisi.
            if ($sisa_piutang > 0 && $nama_pelanggan === '') {
                throw new Exception(
                    'Nama pelanggan wajib diisi untuk transaksi kredit.'
                );
            }

            $no_transaksi = 'TRX-' . date('Ymd-His') . '-' .
                strtoupper(substr(uniqid(), -4));

            $data_transaksi = [
                'no_transaksi'   => $no_transaksi,
                'tanggal'        => date('Y-m-d H:i:s'),
                'nama_pelanggan' => $nama_pelanggan !== ''
                    ? $nama_pelanggan : null,
                'total'          => $total,
                'bayar'          => $bayar,
                'kembalian'      => $kembalian
            ];

            // Simpan ID user jika kolom tersedia dan session memiliki nilainya.
            if ($this->db->field_exists('id_user', 'transaksi')) {
                $id_user = $this->session->userdata('id_user');

                if ($id_user) {
                    $data_transaksi['id_user'] = (int) $id_user;
                }
            }

            if (!$this->db->insert('transaksi', $data_transaksi)) {
                throw new Exception('Gagal menyimpan transaksi.');
            }

            $id_transaksi = $this->db->insert_id();

            if (!$id_transaksi) {
                throw new Exception('ID transaksi gagal dibuat.');
            }

            // Simpan detail dan kurangi stok.
            foreach ($detail as $item) {
                $data_detail = [
                    'id_transaksi' => $id_transaksi,
                    'id_barang'    => $item['id_barang'],
                    'kode_barang'  => $item['kode_barang'],
                    'nama_barang'  => $item['nama_barang'],
                    'harga'        => $item['harga'],
                    'jumlah'       => $item['jumlah'],
                    'subtotal'     => $item['subtotal']
                ];

                if (!$this->db->insert('detail_transaksi', $data_detail)) {
                    throw new Exception('Gagal menyimpan detail transaksi.');
                }

                $this->db
                    ->set('stok', 'stok - ' . (int) $item['jumlah'], false)
                    ->where('id_barang', $item['id_barang'])
                    ->update('barang');

                if ($this->db->affected_rows() < 0) {
                    throw new Exception('Gagal memperbarui stok barang.');
                }
            }

            // Jika pembayaran kurang, buat piutang otomatis.
            if ($sisa_piutang > 0) {
                $no_piutang = 'P-' . date('YmdHis') . '-' .
                    strtoupper(substr(uniqid(), -4));

                $data_piutang = [
                    'id_transaksi'  => $id_transaksi,
                    'no_piutang'    => $no_piutang,
                    'nama_pelanggan'=> $nama_pelanggan,
                    'tanggal'       => date('Y-m-d'),
                    'jatuh_tempo'   => null,
                    'total_piutang' => $total,
                    'sudah_dibayar' => $pembayaran_awal,
                    'sisa_piutang'  => $sisa_piutang,
                    'status'        => 'Belum Lunas',
                    'keterangan'    => 'Piutang otomatis dari transaksi ' .
                        $no_transaksi
                ];

                if (!$this->db->insert('piutang', $data_piutang)) {
                    throw new Exception('Gagal membuat data piutang.');
                }
            }

            if ($this->db->trans_status() === false) {
                throw new Exception('Terjadi kesalahan pada database.');
            }

            $this->db->trans_commit();

            return [
                'status'        => true,
                'message'       => $sisa_piutang > 0
                    ? 'Transaksi berhasil disimpan dan piutang berhasil dibuat.'
                    : 'Transaksi tunai berhasil disimpan.',
                'id_transaksi'  => $id_transaksi,
                'no_transaksi'  => $no_transaksi,
                'total'         => $total,
                'bayar'         => $bayar,
                'kembalian'     => $kembalian,
                'sisa_piutang'  => $sisa_piutang
            ];

        } catch (Exception $e) {
            $this->db->trans_rollback();

            return [
                'status'  => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function get_transaksi($id_transaksi)
    {
        return $this->db
            ->where('id_transaksi', (int) $id_transaksi)
            ->get('transaksi')
            ->row();
    }

    public function get_detail($id_transaksi)
    {
        return $this->db
            ->where('id_transaksi', (int) $id_transaksi)
            ->order_by('id_detail', 'ASC')
            ->get('detail_transaksi')
            ->result();
    }

    // Pemasukan dari penjualan: uang yang benar-benar diterima.
    public function total_pemasukan()
    {
        $result = $this->db
            ->select('COALESCE(SUM(bayar - kembalian), 0) AS total', false)
            ->get('transaksi')
            ->row();

        return $result ? (float) $result->total : 0;
    }
}