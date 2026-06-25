<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function get_by_email($email)
    {
        return $this->db->get_where('users', array('Email' => $email))->row();
    }

    public function get_all_users()
    {
        return $this->db->order_by('id', 'DESC')->get('users')->result();
    }

    public function get_user_by_id($id)
    {
        return $this->db->get_where('users', array('id' => $id))->row();
    }

    public function count_total()
    {
        return $this->db->count_all('users');
    }

    public function count_active()
    {
        return $this->db->where('Status', 1)->count_all_results('users');
    }

    public function count_inactive()
    {
        return $this->db->where('Status', 0)->count_all_results('users');
    }

    public function insert($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('users', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('users');
    }
}
