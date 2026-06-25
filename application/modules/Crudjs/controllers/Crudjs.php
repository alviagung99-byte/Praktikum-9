<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crudjs extends MX_Controller {
    public function __construct(){
        parent::__construct();
        $this->load->model('Crudjs_model');
        $this->load->helper(array('url','form'));
        $this->load->library(array('form_validation','upload','session'));
    }
    public function index(){
        // Cek login - redirect jika belum login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $data['title'] = 'CRUD AJAX Praktikum 9';
        $this->load->view('header', $data);
        $this->load->view('index', $data);
        $this->load->view('footer');
    }
    public function debug(){
        $info = array('database'=>$this->db->database, 'table_posts'=>$this->db->table_exists('posts'), 'record_count'=>$this->db->count_all('posts'));
        return $this->json(array('status'=>'success','data'=>$info));
    }
    public function get_all(){ return $this->json(array('status'=>'success','data'=>$this->Crudjs_model->get_all())); }
    public function get_record($id){
        if (!is_numeric($id)) return $this->json(array('status'=>'error','message'=>'Invalid ID'));
        $record = $this->Crudjs_model->get_by_id($id);
        return $this->json($record ? array('status'=>'success','data'=>$record) : array('status'=>'error','message'=>'Record not found'));
    }
    public function store(){
        $this->form_validation->set_rules('title','Title','required|max_length[255]');
        $this->form_validation->set_rules('author','Author','required|max_length[255]');
        $this->form_validation->set_rules('article','Article','required');
        if ($this->form_validation->run() === FALSE) return $this->json(array('status'=>'error','message'=>strip_tags(validation_errors())));
        $data = array('title'=>$this->input->post('title',TRUE),'author'=>$this->input->post('author',TRUE),'article'=>$this->input->post('article',TRUE),'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s'));
        if (!empty($_FILES['image']['name'])) { $up=$this->_upload_image(); if(!$up['status']) return $this->json(array('status'=>'error','message'=>$up['error'])); $data['image']=$up['file_name']; }
        $id = $this->Crudjs_model->insert($data);
        return $this->json($id ? array('status'=>'success','message'=>'Record created successfully','data'=>$this->Crudjs_model->get_by_id($id)) : array('status'=>'error','message'=>'Failed to create record'));
    }
    public function update($id){
        if (!$this->Crudjs_model->exists($id)) return $this->json(array('status'=>'error','message'=>'Record not found'));
        $data = array('updated_at'=>date('Y-m-d H:i:s'));
        foreach (array('title','author','article') as $f) if ($this->input->post($f) !== null && $this->input->post($f) !== '') $data[$f] = $this->input->post($f, TRUE);
        if (!empty($_FILES['image']['name'])) { $old=$this->Crudjs_model->get_by_id($id); if ($old && $old->image && file_exists('./uploads/posts/'.$old->image)) unlink('./uploads/posts/'.$old->image); $up=$this->_upload_image(); if(!$up['status']) return $this->json(array('status'=>'error','message'=>$up['error'])); $data['image']=$up['file_name']; }
        $ok = $this->Crudjs_model->update($id,$data);
        return $this->json($ok ? array('status'=>'success','message'=>'Record updated successfully','data'=>$this->Crudjs_model->get_by_id($id)) : array('status'=>'error','message'=>'Failed to update record'));
    }
    public function delete($id){
        $record = $this->Crudjs_model->get_by_id($id);
        if (!$record) return $this->json(array('status'=>'error','message'=>'Record not found'));
        if ($record->image && file_exists('./uploads/posts/'.$record->image)) unlink('./uploads/posts/'.$record->image);
        $ok = $this->Crudjs_model->delete($id);
        return $this->json($ok ? array('status'=>'success','message'=>'Record deleted successfully') : array('status'=>'error','message'=>'Failed to delete record'));
    }
    public function test(){ return $this->json(array('status'=>'success','message'=>'API is working')); }
    private function json($arr){ ob_clean(); header('Content-Type: application/json; charset=utf-8'); echo json_encode($arr, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); exit; }
    private function _upload_image(){
        if (!is_dir('./uploads/posts')) mkdir('./uploads/posts',0777,true);
        $config = array('upload_path'=>'./uploads/posts/','allowed_types'=>'jpg|jpeg|png|gif','max_size'=>2048,'file_name'=>'post_'.time().'_'.preg_replace('/[^a-zA-Z0-9_.-]/','_',$_FILES['image']['name']),'overwrite'=>FALSE);
        $this->upload->initialize($config);
        if ($this->upload->do_upload('image')) { $d=$this->upload->data(); return array('status'=>TRUE,'file_name'=>$d['file_name']); }
        return array('status'=>FALSE,'error'=>$this->upload->display_errors('',''));
    }
}
