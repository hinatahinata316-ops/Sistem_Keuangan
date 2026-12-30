
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Pengeluaran_model');
        $this->load->library('form_validation');

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    // Menampilkan seluruh data pengeluaran
    public function index()
    {
        $data['title'] = 'Data Pengeluaran';
        $data['nama'] = $this->session->userdata('nama');
        $data['username'] = $this->session->userdata('username');
        $data['role'] = $this->session->userdata('role');

        $data['pengeluaran'] = $this->Pengeluaran_model->get_all();

        $this->load->view('pengeluaran/index', $data);
    }

    // Menambahkan data pengeluaran
    public function tambah()
    {
        $data['title'] = 'Tambah Pengeluaran';
        $data['nama'] = $this->session->userdata('nama');
        $data['username'] = $this->session->userdata('username');
        $data['role'] = $this->session->userdata('role');

        $data['kategori'] = $this->Pengeluaran_model->get_kategori();

        if ($this->input->method() === 'post') {

            $this->form_validation->set_rules(
                'tanggal',
                'Tanggal',
                'required'
            );

            $this->form_validation->set_rules(
                'id_kategori',
                'Kategori',
                'required|integer'
            );

            $this->form_validation->set_rules(
                'keterangan',
                'Keterangan',
                'required|trim'
            );

            $this->form_validation->set_rules(
                'nominal',
                'Nominal',
                'required|numeric|greater_than[0]'
            );

            if ($this->form_validation->run() === TRUE) {

                $id_kategori = (int) $this->input->post('id_kategori');

                // Memastikan kategori merupakan kategori pengeluaran
                if (!$this->Pengeluaran_model->kategori_valid($id_kategori)) {

                    $this->session->set_flashdata(
                        'error',
                        'Kategori tidak valid atau bukan kategori Pengeluaran.'
                    );

                    redirect('pengeluaran/tambah');
                    return;
                }

                $data_insert = array(
                    'id_kategori' => $id_kategori,
                    'tanggal' => $this->input->post('tanggal', TRUE),
                    'keterangan' => $this->input->post('keterangan', TRUE),
                    'nominal' => $this->input->post('nominal', TRUE)
                );

                $simpan = $this->Pengeluaran_model->insert($data_insert);

                if ($simpan) {

                    $this->session->set_flashdata(
                        'success',
                        'Data pengeluaran berhasil ditambahkan.'
                    );

                    redirect('pengeluaran');
                    return;

                } else {

                    $error = $this->db->error();

                    $pesan = !empty($error['message'])
                        ? $error['message']
                        : 'Terjadi kesalahan database.';

                    $this->session->set_flashdata(
                        'error',
                        'Gagal menyimpan data: ' . $pesan
                    );

                    redirect('pengeluaran/tambah');
                    return;
                }
            }
        }

        $this->load->view('pengeluaran/tambah', $data);
    }

    // Menghapus data pengeluaran
    public function hapus($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            $this->session->set_flashdata(
                'error',
                'ID pengeluaran tidak valid.'
            );

            redirect('pengeluaran');
            return;
        }

        $hapus = $this->Pengeluaran_model->delete($id);

        if ($hapus) {
            $this->session->set_flashdata(
                'success',
                'Data pengeluaran berhasil dihapus.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Data pengeluaran gagal dihapus.'
            );
        }

        redirect('pengeluaran');
    }
}
