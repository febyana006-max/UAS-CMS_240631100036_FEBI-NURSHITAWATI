<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kegiatan_model');
        $this->load->helper('url');
    }

    public function index()
    {
        $data['total_kegiatan'] = $this->Kegiatan_model->hitung_kegiatan();

        $this->load->view('dashboard', $data);
    }
}
