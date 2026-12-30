
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        $this->load->model('Transaksi_model');
        $this->load->model('Barang_model');
    }

    public function index()
    {
        $data['title'] = 'Transaksi Penjualan';

        // Memanggil halaman transaksi secara langsung
        $this->load->view('transaksi/index', $data);
    }

    public function cari_barcode()
    {
        $kode_barang = trim($this->input->get('kode_barang', true));

        if ($kode_barang === '') {
            return $this->json([
                'status' => false,
                'message' => 'Barcode kosong.'
            ]);
        }

        $barang = $this->Barang_model->get_by_kode($kode_barang);

        if (!$barang) {
            return $this->json([
                'status' => false,
                'message' => 'Barang dengan barcode ' .
                    $kode_barang . ' belum terdaftar.'
            ]);
        }

        if ((int) $barang->stok <= 0) {
            return $this->json([
                'status' => false,
                'message' => 'Stok barang habis.'
            ]);
        }

        return $this->json([
            'status' => true,
            'data' => [
                'id_barang'   => $barang->id_barang,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'harga_jual'  => $barang->harga_jual,
                'stok'        => $barang->stok
            ]
        ]);
    }

    public function simpan()
    {
        $items = json_decode($this->input->post('items'), true);
        $bayar = (float) $this->input->post('bayar');

        $nama_pelanggan = trim(
            (string) $this->input->post('nama_pelanggan', true)
        );

        if (!is_array($items) || empty($items)) {
            return $this->json([
                'status' => false,
                'message' => 'Keranjang masih kosong.'
            ]);
        }

        if ($bayar < 0) {
            return $this->json([
                'status' => false,
                'message' => 'Nominal pembayaran tidak valid.'
            ]);
        }

        $hasil = $this->Transaksi_model->simpan_transaksi(
            $items,
            $bayar,
            $nama_pelanggan
        );

        return $this->json($hasil);
    }

    public function struk($id_transaksi = null)
    {
        $id_transaksi = (int) $id_transaksi;

        if ($id_transaksi <= 0) {
            show_404();
        }

        $data['transaksi'] = $this->Transaksi_model
            ->get_transaksi($id_transaksi);

        if (!$data['transaksi']) {
            show_404();
        }

        $data['detail'] = $this->Transaksi_model
            ->get_detail($id_transaksi);

        $data['piutang'] = $this->db
            ->where('id_transaksi', $id_transaksi)
            ->get('piutang')
            ->row();

        $this->load->view('transaksi/struk', $data);
    }

    private function json($data)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));

        return;
    }
}
