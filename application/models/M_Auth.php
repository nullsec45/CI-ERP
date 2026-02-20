<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_Auth extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function login($username)
    {
        $this->db->select("username,password");
        $this->db->from("users");
        $this->db->where("username", $username);

        $query = $this->db->get();
        return $query->result();
    }

    public function register()
    {
        try {
            $data = $this->input->post();

            $this->db->insert('users', [
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT)
            ]);



            return ['status' => 'success', 'message' => 'Register Success'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
