<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Posts extends MX_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth');
        $this->load->model('Post_model');
    }

    public function index() {
        $data['title'] = 'Data Post';
        $data['posts'] = $this->Post_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('posts/index', $data);
        $this->load->view('templates/footer');
    }

    public function create() {
        $data['title'] = 'Tambah Post';
        $this->load->view('templates/header', $data);
        $this->load->view('posts/form', $data);
        $this->load->view('templates/footer');
    }

    public function store() {
        $this->save();
    }

    public function edit($id) {
        $post = $this->Post_model->get_by_id($id);
        if (!$post) show_404();
        $data['title'] = 'Edit Post';
        $data['post'] = $post;
        $this->load->view('templates/header', $data);
        $this->load->view('posts/form', $data);
        $this->load->view('templates/footer');
    }

    public function update($id) {
        $this->save($id);
    }

    private function save($id = null) {
        $this->form_validation->set_rules('title', 'Judul', 'required|max_length[255]');
        $this->form_validation->set_rules('author', 'Penulis', 'required|max_length[100]');
        $this->form_validation->set_rules('article', 'Artikel', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($id ? 'posts/edit/'.$id : 'posts/create');
        }

        $data = array(
            'title' => $this->input->post('title', TRUE),
            'author' => $this->input->post('author', TRUE),
            'article' => $this->input->post('article', TRUE),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if ($id === null) $data['created_at'] = date('Y-m-d H:i:s');

        if (!empty($_FILES['image']['name'])) {
            $old = $id ? $this->Post_model->get_by_id($id) : null;
            $upload = $this->_upload_image();
            if (!$upload['status']) {
                $this->session->set_flashdata('error', $upload['error']);
                redirect($id ? 'posts/edit/'.$id : 'posts/create');
            }
            $data['image'] = $upload['file_name'];
            if ($old && $old->image && file_exists('./uploads/posts/'.$old->image)) {
                unlink('./uploads/posts/'.$old->image);
            }
        }

        $result = $id ? $this->Post_model->update($id, $data) : $this->Post_model->insert($data);
        $this->session->set_flashdata($result ? 'success' : 'error', $result ? 'Data berhasil disimpan.' : 'Data gagal disimpan.');
        redirect('posts');
    }

    public function show($id) {
        $post = $this->Post_model->get_by_id($id);
        if (!$post) show_404();
        $data['title'] = $post->title;
        $data['post'] = $post;
        $this->load->view('templates/header', $data);
        $this->load->view('posts/show', $data);
        $this->load->view('templates/footer');
    }

    public function delete($id) {
        $post = $this->Post_model->get_by_id($id);
        if (!$post) show_404();
        if ($post->image && file_exists('./uploads/posts/'.$post->image)) unlink('./uploads/posts/'.$post->image);
        $this->Post_model->delete($id);
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect('posts');
    }

    private function _upload_image() {
        if (!is_dir('./uploads/posts')) mkdir('./uploads/posts', 0777, TRUE);
        $config['upload_path'] = './uploads/posts/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $config['file_name'] = 'post_'.time().'_'.preg_replace('/[^a-zA-Z0-9_\.]/', '_', $_FILES['image']['name']);
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('image')) {
            $data = $this->upload->data();
            return array('status' => TRUE, 'file_name' => $data['file_name']);
        }
        return array('status' => FALSE, 'error' => $this->upload->display_errors('', ''));
    }
}
