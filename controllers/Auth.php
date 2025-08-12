<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model'); 
        $this->load->library(['session', 'form_validation']);
    }

    public function index()
    {
        $data['title'] = 'Login';
        $this->load->view('templates/auth_header', $data);
        $this->load->view('auth/login');
        $this->load->view('templates/auth_footer');
    }

    public function login()
    {
        $email = $this->input->post('email', true);
        $password = $this->input->post('password', true);

        // Login tanpa hash
        $users = $this->db->get_where('users', [
            'email'    => $email,
            'password' => $password
        ])->row();

        if ($users) {
            $this->session->set_userdata([
                'user_id'   => $users->user_id,
                'full_name' => $users->full_name,
                'email'     => $users->email,
                'role'      => $users->role,
                'logged_in' => true
            ]);
            redirect('home');
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }

    public function register()
    {
        $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required|trim|min_length[3]', [
            'required'   => 'Nama lengkap wajib diisi',
            'min_length' => 'Nama lengkap minimal 3 karakter'
        ]);
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]', [
            'required'    => 'Email wajib diisi',
            'valid_email' => 'Format email tidak valid',
            'is_unique'   => 'Email sudah digunakan!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[5]', [
            'required'   => 'Password wajib diisi',
            'min_length' => 'Password minimal 5 karakter'
        ]);
        $this->form_validation->set_rules('password2', 'Konfirmasi Password', 'required|trim|matches[password]', [
            'matches'    => 'Konfirmasi password tidak sama!'
        ]);

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Daftar Akun';
            $this->load->view('templates/auth_header', $data);
            $this->load->view('auth/register');
            $this->load->view('templates/auth_footer');
        } else {
            $data = [
                'full_name'    => htmlspecialchars($this->input->post('full_name', true)),
                'email'        => htmlspecialchars($this->input->post('email', true)),
                'phone_number' => htmlspecialchars($this->input->post('phone_number', true)),
                'password'     => $this->input->post('password', true), // TANPA hash
                'role'         => 'admin', // otomatis admin
                'created_at'   => date('Y-m-d H:i:s')
            ];

            $this->db->insert('users', $data);
            $this->session->set_flashdata('flash', 'Akun berhasil dibuat, silakan login!');
            redirect('auth');
        }
    }
}
