<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Barang_model');
    }

    // =========================================================
    // HALAMAN DATA BARANG
    // =========================================================
    public function index()
    {
        $data['barang'] = $this->Barang_model->get_all();

        $this->load->view('barang/index', $data);
    }

    // =========================================================
    // HALAMAN TAMBAH BARANG
    // =========================================================
    public function tambah()
    {
        $this->load->view('barang/tambah');
    }

    // =========================================================
    // SIMPAN BARANG
    // =========================================================
    public function simpan()
    {
        $kode_barang = trim(
            $this->input->post('kode_barang', true)
        );

        $nama_barang = trim(
            $this->input->post('nama_barang', true)
        );

        // Validasi barcode
        if (empty($kode_barang)) {

            $this->session->set_flashdata(
                'error',
                'Barcode tidak boleh kosong!'
            );

            redirect('barang/tambah');
            return;
        }

        // Validasi nama
        if (empty($nama_barang)) {

            $this->session->set_flashdata(
                'error',
                'Nama barang wajib diisi!'
            );

            redirect('barang/tambah');
            return;
        }

        // Cek barcode sudah ada
        if ($this->Barang_model->cek_kode($kode_barang) > 0) {

            $this->session->set_flashdata(
                'error',
                'Barcode sudah terdaftar di database!'
            );

            redirect('barang/tambah');
            return;
        }

        $data = [

            'kode_barang'  => $kode_barang,

            'nama_barang'  => $nama_barang,

            'kategori'     => $this->input->post(
                'kategori',
                true
            ),

            'satuan'       => $this->input->post(
                'satuan',
                true
            ),

            'stok'         => $this->input->post(
                'stok',
                true
            ),

            'stok_minimum' => $this->input->post(
                'stok_minimum',
                true
            ),

            'harga_beli'   => $this->input->post(
                'harga_beli',
                true
            ),

            'harga_jual'   => $this->input->post(
                'harga_jual',
                true
            )
        ];

        if ($this->Barang_model->insert($data)) {

            $this->session->set_flashdata(
                'success',
                'Data barang berhasil disimpan!'
            );

            redirect('barang');

        } else {

            $this->session->set_flashdata(
                'error',
                'Data barang gagal disimpan!'
            );

            redirect('barang/tambah');
        }
    }

    // =========================================================
    // CARI BARANG BERDASARKAN BARCODE
    // =========================================================
    public function cari_barcode()
    {
        $kode_barang = trim(
            $this->input->get('kode_barang', true)
        );

        if (empty($kode_barang)) {

            $this->output
                ->set_content_type('application/json')
                ->set_output(
                    json_encode([
                        'status'  => false,
                        'message' => 'Barcode kosong!'
                    ])
                );

            return;
        }

        $barang = $this->Barang_model
                       ->get_by_kode($kode_barang);

        if ($barang) {

            $this->output
                ->set_content_type('application/json')
                ->set_output(
                    json_encode([
                        'status' => true,
                        'data'   => $barang
                    ])
                );

        } else {

            $this->output
                ->set_content_type('application/json')
                ->set_output(
                    json_encode([
                        'status'  => false,
                        'message' => 'Barcode belum terdaftar di database.'
                    ])
                );
        }
    }

    // =========================================================
    // HALAMAN EDIT
    // =========================================================
    public function edit($id)
    {
        $data['barang'] = $this->Barang_model->get_by_id($id);

        if (!$data['barang']) {

            show_404();
            return;
        }

        $this->load->view(
            'barang/edit',
            $data
        );
    }

    // =========================================================
    // UPDATE BARANG
    // =========================================================
    public function update($id)
    {
        $kode_barang = trim(
            $this->input->post('kode_barang', true)
        );

        if (empty($kode_barang)) {

            $this->session->set_flashdata(
                'error',
                'Barcode tidak boleh kosong!'
            );

            redirect('barang/edit/' . $id);
            return;
        }

        // Cek barcode digunakan barang lain
        if (
            $this->Barang_model->cek_kode(
                $kode_barang,
                $id
            ) > 0
        ) {

            $this->session->set_flashdata(
                'error',
                'Barcode sudah digunakan barang lain!'
            );

            redirect('barang/edit/' . $id);
            return;
        }

        $data = [

            'kode_barang'  => $kode_barang,

            'nama_barang'  => $this->input->post(
                'nama_barang',
                true
            ),

            'kategori'     => $this->input->post(
                'kategori',
                true
            ),

            'satuan'       => $this->input->post(
                'satuan',
                true
            ),

            'stok'         => $this->input->post(
                'stok',
                true
            ),

            'stok_minimum' => $this->input->post(
                'stok_minimum',
                true
            ),

            'harga_beli'   => $this->input->post(
                'harga_beli',
                true
            ),

            'harga_jual'   => $this->input->post(
                'harga_jual',
                true
            ),

            'updated_at'   => date(
                'Y-m-d H:i:s'
            )
        ];

        if (
            $this->Barang_model->update(
                $id,
                $data
            )
        ) {

            $this->session->set_flashdata(
                'success',
                'Data barang berhasil diperbarui!'
            );

        } else {

            $this->session->set_flashdata(
                'error',
                'Data barang gagal diperbarui!'
            );
        }

        redirect('barang');
    }

    // =========================================================
    // HAPUS BARANG
    // =========================================================
    public function hapus($id)
    {
        if (
            $this->Barang_model->delete($id)
        ) {

            $this->session->set_flashdata(
                'success',
                'Data barang berhasil dihapus!'
            );

        } else {

            $this->session->set_flashdata(
                'error',
                'Data barang gagal dihapus!'
            );
        }

        redirect('barang');
    }
}