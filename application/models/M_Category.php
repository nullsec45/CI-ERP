<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_Category extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all()
    {
        $this->db->select('id, name');
        $this->db->from('product_categories');
        $query = $this->db->get();
        return $query->result();
    }
}
