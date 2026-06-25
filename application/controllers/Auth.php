<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'session'));
    }

    public function index()
    {
        if ($this->session->userdata('logged_in') === TRUE) {
            redirect('dashboard');
        }

        $this->load->view('auth/login');
    }

    public function login()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE);
        $user     = $this->User_model->get_by_email($email);

        if (!$user) {
            $this->session->set_flashdata('error', 'Email tidak ditemukan!');
            redirect('auth');
            return;
        }

        // Dukung password lama (plain text) dan baru (bcrypt)
        $password_valid = password_verify($password, $user->Password) || $password === $user->Password;

        if (!$password_valid) {
            $this->session->set_flashdata('error', 'Password salah!');
            redirect('auth');
            return;
        }

        $this->session->set_userdata(array(
            'user_id'   => $user->id,
            'nama'      => $user->Nama,
            'email'     => $user->Email,
            'role'      => $user->Role,
            'logged_in' => TRUE
        ));

        redirect('dashboard');
    }

    public function register()
    {
        if ($this->session->userdata('logged_in') === TRUE) {
            redirect('dashboard');
        }

        $this->load->view('auth/register');
    }

    public function register_process()
    {
        $this->form_validation->set_rules('name',             'Nama',                'required|max_length[255]');
        $this->form_validation->set_rules('email',            'Email',               'required|valid_email|max_length[255]|is_unique[users.Email]');
        $this->form_validation->set_rules('password',         'Password',            'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');
        $this->form_validation->set_rules('role',             'Role',                'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/register');
            return;
        }

        $gambar = '';
        if (!empty($_FILES['fileToUpload']['name'])) {
            $upload_path = './uploads/posts/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, TRUE);
            }

            $this->load->library('upload');
            $config = array(
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|gif',
                'max_size'      => 2048,
                'file_name'     => time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $_FILES['fileToUpload']['name']),
                'overwrite'     => FALSE
            );
            $this->upload->initialize($config);

            if ($this->upload->do_upload('fileToUpload')) {
                $gambar = 'posts/' . $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('auth/register');
                return;
            }
        }

        $data = array(
            'Nama'     => $this->input->post('name',  TRUE),
            'Email'    => $this->input->post('email', TRUE),
            'Password' => password_hash($this->input->post('password', TRUE), PASSWORD_DEFAULT),
            'Role'     => $this->input->post('role',  TRUE),
            'Status'   => 1,
            'Gambar'   => $gambar
        );

        if ($this->User_model->insert($data)) {
            $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
            redirect('auth');
        } else {
            $this->session->set_flashdata('error', 'Registrasi gagal, coba lagi.');
            redirect('auth/register');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
