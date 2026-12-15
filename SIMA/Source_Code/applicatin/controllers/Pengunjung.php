
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengunjung extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kegiatan_model');
        $this->load->helper('url');
    }

    public function index()
    {
        $data['kegiatan'] = $this->Kegiatan_model->get_all();

        $this->load->view('pengunjung/index', $data);
    }
}
