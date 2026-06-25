<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth');
        // Load Post_model from the Posts HMVC module
        $this->load->model('Posts/Post_model', 'Post_model');
    }

    public function index() {
        $data['title']        = 'Dashboard';
        $data['total_posts']  = $this->Post_model->count_all();
        $data['latest_posts'] = $this->Post_model->get_latest(5);

        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
