<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Piutang_model extends CI_Model
{
    private $table = 'piutang';

    public function get_all()
    {
        return $this->db
            ->order_by('id_piutang', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->where('id_piutang', (int) $id)
            ->get($this->table)
            ->row();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id_piutang', (int) $id)
            ->update($this->table, $data);
    }

    public function hapus($id)
    {
        $this->db->trans_begin();

        // Hapus riwayat pembayaran terlebih dahulu.
        $this->db
            ->where('id_piutang', (int) $id)
            ->delete('pembayaran_piutang');

        $this->db
            ->where('id_piutang', (int) $id)
            ->delete($this->table);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    public function total_piutang()
    {
        $row = $this->db
            ->select_sum('sisa_piutang', 'total')
            ->where('status', 'Belum Lunas')
            ->get($this->table)
            ->row();

        return $row && $row->total !== null
            ? (float) $row->total
            : 0;
    }

    public function jumlah_belum_lunas()
    {
        return $this->db
            ->where('status', 'Belum Lunas')
            ->count_all_results($this->table);
    }

    public function jumlah_lunas()
    {
        return $this->db
            ->where('status', 'Lunas')
            ->count_all_results($this->table);
    }

    public function no_piutang_ada($no_piutang, $id = null)
    {
        $this->db->where('no_piutang', $no_piutang);

        if ($id !== null) {
            $this->db->where('id_piutang !=', (int) $id);
        }

        return $this->db->count_all_results($this->table) > 0;
    }

    // Memproses pembayaran dan menyimpan riwayatnya.
    public function proses_pembayaran(
        $id_piutang,
        $jumlah_bayar,
        $keterangan = ''
    ) {
        $this->db->trans_begin();

        try {
            $piutang = $this->db
                ->query(
                    "SELECT * FROM piutang WHERE id_piutang = ? FOR UPDATE",
                    [(int) $id_piutang]
                )
                ->row();

            if (!$piutang) {
                throw new Exception('Data piutang tidak ditemukan.');
            }

            if ($piutang->status === 'Lunas') {
                throw new Exception('Piutang ini sudah lunas.');
            }

            $jumlah_bayar = (float) $jumlah_bayar;
            $sisa_sebelumnya = (float) $piutang->sisa_piutang;

            if ($jumlah_bayar <= 0) {
                throw new Exception('Pembayaran harus lebih dari Rp 0.');
            }

            if ($jumlah_bayar > $sisa_sebelumnya) {
                throw new Exception(
                    'Pembayaran melebihi sisa piutang sebesar Rp ' .
                    number_format($sisa_sebelumnya, 0, ',', '.')
                );
            }

            $sudah_dibayar = (float) $piutang->sudah_dibayar +
                $jumlah_bayar;

            $sisa_baru = $sisa_sebelumnya - $jumlah_bayar;

            if ($sisa_baru < 0.01) {
                $sisa_baru = 0;
            }

            $status = $sisa_baru <= 0 ? 'Lunas' : 'Belum Lunas';

            // Update saldo piutang.
            $this->db
                ->where('id_piutang', (int) $id_piutang)
                ->update('piutang', [
                    'sudah_dibayar' => $sudah_dibayar,
                    'sisa_piutang'  => $sisa_baru,
                    'status'        => $status
                ]);

            if ($this->db->trans_status() === false) {
                throw new Exception('Gagal memperbarui piutang.');
            }

            // Simpan riwayat pembayaran lanjutan.
            $this->db->insert('pembayaran_piutang', [
                'id_piutang'   => (int) $id_piutang,
                'tanggal_bayar'=> date('Y-m-d H:i:s'),
                'jumlah_bayar' => $jumlah_bayar,
                'keterangan'   => $keterangan
            ]);

            if ($this->db->trans_status() === false) {
                throw new Exception('Gagal menyimpan riwayat pembayaran.');
            }

            $this->db->trans_commit();

            return [
                'status' => true,
                'message' => $status === 'Lunas'
                    ? 'Pembayaran berhasil. Piutang sudah lunas.'
                    : 'Pembayaran berhasil disimpan.',
                'sudah_dibayar' => $sudah_dibayar,
                'sisa_piutang' => $sisa_baru,
                'status_piutang' => $status
            ];

        } catch (Exception $e) {
            $this->db->trans_rollback();

            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function get_riwayat_pembayaran($id_piutang)
    {
        return $this->db
            ->where('id_piutang', (int) $id_piutang)
            ->order_by('tanggal_bayar', 'DESC')
            ->get('pembayaran_piutang')
            ->result();
    }
}