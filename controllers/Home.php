<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Proteksi jika belum login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['judul']    = "Dashboard";
        $data['fullname'] = $this->session->userdata('fullname'); // ambil dari session

        $this->load->view("templates/header", $data);
        $this->load->view("home/index", $data);
        $this->load->view("templates/footer");
    }
}
