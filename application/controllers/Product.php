<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product extends CI_Controller
{

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     *	- or -
     * 		http://example.com/index.php/welcome/index
     *	- or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/userguide3/general/urls.html
     */

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) {
            redirect('Auth/page_login');
        }

        $this->load->library('form_validation');
    }


    public function index()
    {
        $data = [
            'title' => 'Barang - Daftar Barang',
            'products' => $this->M_Product->get_all()
        ];

        $this->load->view('dashboard/product/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Barang - Tambah Barang',
            'categories' => $this->M_Category->get_all()
        ];

        $this->load->view('dashboard/product/create', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('name', 'Nama Produk', 'required|trim');
        $this->form_validation->set_rules('categories_id', 'Kategori', 'required');
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('buying_date', 'Tanggal Pembelian', 'required');

        if ($this->form_validation->run() == FALSE) {
            redirect("Product/store");
        } else {
            $post = $this->input->post();
            $result = $this->M_Product->insert($post);

            if ($result['status'] === 'success') {
                $this->session->set_flashdata('success', $result['message']);
            } else {
                $this->session->set_flashdata('error', $result['message']);
            }

            redirect('Product/index');
        }
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Barang - Edit Barang',
            'product' => $this->M_Product->get_by_id($id),
            'categories' => $this->M_Category->get_all()
        ];

        $this->load->view('dashboard/product/edit', $data);
    }

    public function update($id)
    {
        $this->form_validation->set_rules('name', 'Nama Produk', 'required|trim');
        $this->form_validation->set_rules('categories_id', 'Kategori', 'required');
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Produk';
            $data['product'] = $this->M_Product->get_by_id($id);

            if (!$data['product']) {
                $this->session->set_flashdata('error', 'Data tidak ditemukan');
                redirect('Product');
            }

            $this->load->view('dashboard/product/edit', $data);
        } else {
            $post = $this->input->post();
            $result = $this->M_Product->update($id, $post);

            if ($result['status'] === 'success') {
                $this->session->set_flashdata('success', $result['message']);
            } else {
                $this->session->set_flashdata('error', $result['message']);
            }
            redirect('Product');
        }
    }

    public function delete($id)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $result = $this->M_Product->delete($id);

        echo json_encode($result);
    }
}
