<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'upload', 'session'));

        if ($this->session->userdata('logged_in') !== TRUE) {
            redirect('auth');
        }
    }

    public function dashboard()
    {
        $data['users'] = $this->User_model->get_all_users();
        $data['total'] = $this->User_model->count_total();
        $data['active'] = $this->User_model->count_active();
        $data['inactive'] = $this->User_model->count_inactive();

        $this->load->view('users/dashboard', $data);
    }

    public function index()
    {
        $data['users'] = $this->User_model->get_all_users();
        $this->load->view('users/index', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('name', 'Nama', 'required|max_length[255]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[255]|is_unique[users.Email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('role', 'Peran', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('users');
            return;
        }

        $data = array(
            'Nama'     => $this->input->post('name', TRUE),
            'Email'    => $this->input->post('email', TRUE),
            'Password' => password_hash($this->input->post('password', TRUE), PASSWORD_DEFAULT),
            'Role'     => $this->input->post('role', TRUE),
            'Status'   => $this->input->post('status', TRUE),
            'Gambar'   => ''
        );

        if (!empty($_FILES['fileToUpload']['name'])) {
            $upload_result = $this->_upload_image();
            if ($upload_result['status']) {
                $data['Gambar'] = 'posts/' . $upload_result['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload_result['error']);
                redirect('users');
                return;
            }
        }

        if ($this->User_model->insert($data)) {
            $this->session->set_flashdata('success', 'User berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'User gagal ditambahkan!');
        }

        redirect('users');
    }

    public function update($id)
    {
        $user = $this->User_model->get_user_by_id($id);
        if (!$user) {
            show_404();
            return;
        }

        $this->form_validation->set_rules('name', 'Nama', 'required|max_length[255]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[255]');
        $this->form_validation->set_rules('role', 'Peran', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('users');
            return;
        }

        $data = array(
            'Nama'   => $this->input->post('name', TRUE),
            'Email'  => $this->input->post('email', TRUE),
            'Role'   => $this->input->post('role', TRUE),
            'Status' => $this->input->post('status', TRUE)
        );

        $password = $this->input->post('password', TRUE);
        if (!empty($password)) {
            $data['Password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if (!empty($_FILES['fileToUpload']['name'])) {
            if (!empty($user->Gambar)) {
                $old_image_path = './uploads/' . $user->Gambar;
                if (is_file($old_image_path)) {
                    unlink($old_image_path);
                }
            }

            $upload_result = $this->_upload_image();
            if ($upload_result['status']) {
                $data['Gambar'] = 'posts/' . $upload_result['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload_result['error']);
                redirect('users');
                return;
            }
        }

        if ($this->User_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'User berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'User gagal diperbarui!');
        }

        redirect('users');
    }

    public function delete($id)
    {
        $user = $this->User_model->get_user_by_id($id);
        if (!$user) {
            $this->session->set_flashdata('error', 'User tidak ditemukan!');
            redirect('users');
            return;
        }

        if (!empty($user->Gambar)) {
            $image_path = './uploads/' . $user->Gambar;
            if (is_file($image_path)) {
                unlink($image_path);
            }
        }

        if ($this->User_model->delete($id)) {
            $this->session->set_flashdata('success', 'User berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'User gagal dihapus!');
        }

        redirect('users');
    }

    private function _upload_image()
    {
        $upload_path = './uploads/posts/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $original_name = $_FILES['fileToUpload']['name'];
        $sanitized_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $original_name);
        $file_name = time() . '_' . $sanitized_name;

        $config = array(
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|gif',
            'max_size'      => 2048,
            'file_name'     => $file_name,
            'overwrite'     => FALSE
        );

        $this->upload->initialize($config);

        if ($this->upload->do_upload('fileToUpload')) {
            $upload_data = $this->upload->data();
            return array('status' => TRUE, 'file_name' => $upload_data['file_name']);
        }

        return array('status' => FALSE, 'error' => $this->upload->display_errors('', ''));
    }
}
