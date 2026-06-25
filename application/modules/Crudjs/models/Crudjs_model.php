<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crudjs_model extends CI_Model {
    private $table = 'posts';
    public function __construct(){ parent::__construct(); $this->load->database(); }
    public function get_all(){
        $records = $this->db->order_by('id','DESC')->get($this->table)->result();
        foreach ($records as $r) $r->image_url = !empty($r->image) ? base_url('uploads/posts/'.$r->image) : null;
        return $records;
    }
    public function get_by_id($id){
        $r = $this->db->get_where($this->table, array('id'=>$id))->row();
        if ($r) $r->image_url = !empty($r->image) ? base_url('uploads/posts/'.$r->image) : null;
        return $r;
    }
    public function insert($data){ $this->db->insert($this->table,$data); return $this->db->insert_id(); }
    public function update($id,$data){ return $this->db->where('id',$id)->update($this->table,$data); }
    public function delete($id){ return $this->db->where('id',$id)->delete($this->table); }
    public function exists($id){ return $this->db->where('id',$id)->count_all_results($this->table) > 0; }
}
