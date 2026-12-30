<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->load->view('auth/login');
    }

    public function login()
    {
        // Mengambil username dan password dari form
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        // Cek ke database
        $user = $this->Auth_model->login($username, $password);

        if ($user) {

            $session_data = array(
                'id_user'   => $user->id_user,
                'nama'      => $user->nama,
                'username'  => $user->username,
                'role'      => $user->role,
                'logged_in' => TRUE
            );

            $this->session->set_userdata($session_data);

            redirect('dashboard');

        } else {

            $this->session->set_flashdata(
                'error',
                'Username atau password salah!'
            );

            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();

        redirect('auth');
    }
}