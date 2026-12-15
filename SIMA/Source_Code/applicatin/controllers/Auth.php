<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
    }

    public function login()
    {
        if ($this->session->userdata('admin_login')) {
            redirect('home');
        }

        $this->load->view('auth/login');
    }

    public function proses_login()
    {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password');

        $admin = $this->Admin_model->cek_username($username);

        if ($admin && password_verify($password, $admin->password)) {

            $this->session->sess_regenerate(TRUE);

            $this->session->set_userdata(array(
                'admin_login' => TRUE,
                'id_admin' => $admin->id_admin,
                'nama_admin' => $admin->nama_admin
            ));

            redirect('home');

        } else {
            $this->session->set_flashdata(
                'error',
                'Username atau password salah!'
            );

            redirect('auth/login');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
