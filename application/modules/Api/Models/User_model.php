<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Api/User_model - digunakan untuk REST API endpoint
 * Mapping kolom: id, Nama (name), Email (email), Password (password), created_at, updated_at
 */
class User_model extends CI_Model {

    private $table = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all users
     */
    public function get_all()
    {
        $query = $this->db->select('id, Nama as name, Email as email, created_at, updated_at')
                          ->get($this->table);
        return $query->result();
    }

    /**
     * Get user by ID
     * Mengembalikan row dengan field alias lowercase agar kompatibel dengan API
     */
    public function get_by_id($id)
    {
        $query = $this->db->select('id, Nama as name, Email as email, created_at, updated_at')
                          ->get_where($this->table, array('id' => $id));
        return $query->row();
    }

    /**
     * Get user by email (untuk login - perlu password)
     */
    public function get_by_email($email)
    {
        // Query dengan alias agar API bisa akses ->email dan ->password secara lowercase
        $query = $this->db->select('id, Nama as name, Email as email, Password as password, created_at, updated_at')
                          ->get_where($this->table, array('Email' => $email));
        return $query->row();
    }

    /**
     * Create new user
     * Input: ['name', 'email', 'password']
     * Disimpan ke kolom: Nama, Email, Password
     */
    public function create($data)
    {
        $insert = array(
            'Nama'       => isset($data['name'])     ? $data['name']     : '',
            'Email'      => isset($data['email'])    ? $data['email']    : '',
            'Password'   => isset($data['password']) ? $data['password'] : '',
            'Role'       => 'user',
            'Status'     => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        );

        $this->db->insert($this->table, $insert);
        return $this->db->insert_id();
    }

    /**
     * Update user
     */
    public function update($id, $data)
    {
        $update = array('updated_at' => date('Y-m-d H:i:s'));

        if (isset($data['name']))     $update['Nama']     = $data['name'];
        if (isset($data['email']))    $update['Email']    = $data['email'];
        if (isset($data['password'])) $update['Password'] = $data['password'];

        $this->db->where('id', $id);
        return $this->db->update($this->table, $update);
    }

    /**
     * Delete user
     */
    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Check if email already exists
     */
    public function email_exists($email)
    {
        $query = $this->db->get_where($this->table, array('Email' => $email));
        return $query->num_rows() > 0;
    }

    /**
     * Check if user exists by ID
     */
    public function exists($id)
    {
        $query = $this->db->get_where($this->table, array('id' => $id));
        return $query->num_rows() > 0;
    }
}
