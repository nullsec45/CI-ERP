<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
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



    public function page_login()
    {
        $data = [
            "title" => "Login Page"
        ];

        $this->load->view('auth/login', $data);
    }


    public function login()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_rules('username', 'Username', 'required|trim', [
            'required' => 'Username wajib diisi!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required', [
            'required' => 'Password wajib diisi!'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $this->page_login();
        } else {
            try {
                $username = $this->input->post('username');
                $password = $this->input->post('password');

                $user = $this->M_Auth->login($username);

                if (!empty($user)) {
                    if ($password === $this->encryption->decrypt($user[0]->password)) {
                        $session = array(
                            'authenticated' => true,
                            'username' => $user[0]->username
                        );
                        $this->session->set_userdata($session);
                        redirect('Home/index');
                    } else {
                        $this->session->set_flashdata('error', 'Username atau Password yang Anda masukkan salah!');
                        redirect('Auth/page_login');
                    }
                } else {
                    $this->session->set_flashdata('error', 'Username atau Password yang Anda masukkan salah!');
                    redirect('Auth/page_login');
                }
            } catch (\Exception $e) {
                $this->session->set_flashdata('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
                redirect('Auth/page_login');
            }
        }
    }

    public function logout()
    {
        if (!$this->session->userdata('username')) {
            redirect("Auth/page_login");
        }

        $this->session->sess_destroy();


        redirect("Auth/page_login");
    }
}
