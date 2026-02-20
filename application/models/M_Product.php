<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_Product extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all()
    {
        $this->db->select('products.id as product_id, products.name, products.price, product_categories.name as category_name, buying_date');
        $this->db->from('products');
        $this->db->join('product_categories', 'products.categories_id = product_categories.id');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('products.id as product_id, categories_id, products.name, products.price, product_categories.name as category_name, buying_date');
        $this->db->from('products');
        $this->db->join('product_categories', 'products.categories_id = product_categories.id');
        $this->db->where('products.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    public function dashboard()
    {
        $this->db->select('product_categories.name as category_name, SUM(products.price) as total_price');
        $this->db->from('products');
        $this->db->join('product_categories', 'products.categories_id = product_categories.id');
        $this->db->group_by('products.categories_id');
        $query = $this->db->get();
        return $query->result();
    }

    public function insert($data)
    {
        $this->db->trans_start();
        try {
            $this->db->insert('products', [
                'name' => $data['name'],
                'categories_id' => $data['categories_id'],
                'price' => $data['price'],
                'buying_date' => $data['buying_date'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to insert product');
            }

            return ['status' => 'success', 'message' => 'Product created successfully'];
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function update($id, $data)
    {
        $this->db->trans_start();
        try {
            $this->db->where('id', $id);
            $this->db->update('products', [
                'name' => $data['name'],
                'categories_id' => $data['categories_id'],
                'price' => $data['price'],
                'buying_date' => $data['buying_date'],
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to update product');
            }

            return ['status' => 'success', 'message' => 'Product updated successfully'];
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function delete($id)
    {
        $this->db->trans_start();
        try {
            $this->db->where('id', $id);
            $this->db->delete('products');

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to delete product');
            }

            return ['status' => 'success', 'message' => 'Product deleted successfully'];
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}