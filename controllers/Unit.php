<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unit extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Units_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['judul'] = 'Daftar Unit';
        $data['unit']  = $this->Units_model->getAllUnit();

        if( $this->input->post('keyword') ) {
            $data['unit'] = $this->Units_model->cariDataUnit();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('unit/index', $data);
        $this->load->view('templates/footer');
    }

    // Method baru untuk proses AJAX submit form tambah unit
    public function save()
    {
        if(!$this->input->is_ajax_request()) {
            show_404();
        }

        // Validasi input minimal
        $this->form_validation->set_rules('unit_number', 'No Unit', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]);
        } else {
            $data = [
                'unit_number' => $this->input->post('unit_number'),
                'status' => strtolower($this->input->post('status'))
            ];

            $insert = $this->Units_model->insertUnit($data);

            if ($insert) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Unit berhasil disimpan'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menyimpan data'
                ]);
            }
        }
    }

    public function tambah()
    {
        $data['judul'] = 'Form Tambah Unit';

        $this->form_validation->set_rules('unit_number', 'No Unit', 'required');
        $this->form_validation->set_rules('floor_number', 'Lantai', 'required');
        $this->form_validation->set_rules('bedrooms', 'Tempat Tidur', 'required|integer');
        $this->form_validation->set_rules('bathrooms', 'Kamar Mandi', 'required|integer');
        $this->form_validation->set_rules('size_sq_m', 'Ukuran', 'required');
        $this->form_validation->set_rules('monthly_rent', 'Harga Perbulan', 'required');

        if( $this->form_validation->run() == FALSE){  
            $this->load->view('templates/header', $data);
            $this->load->view('unit/tambah');
            $this->load->view('templates/footer');

        } else{
            $this->Units_model->tambahDataUnit();
            $this->session->set_flashdata('flash', 'Ditambahkan');
            redirect('unit');
        }
    }

    public function hapus($id)
    {
        $this->Units_model->hapusDataUnit($id);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('unit');
    }

    public function detail($id)
    {
        $data['judul'] = 'Detail Unit';
        $data['unit'] = $this->Units_model->getUnitById($id);
        $this->load->view('templates/header', $data);
        $this->load->view('unit/detail', $data);
        $this->load->view('templates/footer');
    }

    public function ubah($id)
    {
        $data['judul'] = 'Form ubah Unit';
        $data['unit'] = $this->Units_model->getUnitById($id);
        $data['status']= ['Available', 'Occupied', 'Maintenance'];

        $this->form_validation->set_rules('unit_number', 'No Unit', 'required');
        $this->form_validation->set_rules('floor_number', 'Lantai', 'required');
        $this->form_validation->set_rules('bedrooms', 'Tempat Tidur', 'required|integer');
        $this->form_validation->set_rules('bathrooms', 'Kamar Mandi', 'required|integer');
        $this->form_validation->set_rules('size_sq_m', 'Ukuran', 'required');
        $this->form_validation->set_rules('monthly_rent', 'Harga Perbulan', 'required');

        if( $this->form_validation->run() == FALSE){  
            $this->load->view('templates/header', $data);
            $this->load->view('unit/ubah', $data);
            $this->load->view('templates/footer');

        } else{
            $this->Units_model->ubahDataUnit();
            $this->session->set_flashdata('flash', 'Diubah');
            redirect('unit');
        }
    }
}
