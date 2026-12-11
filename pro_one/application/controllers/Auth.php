<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Auth extends CI_Controller{

    public function index() {
        if ($this->session->userdata('role') == 'mulia') redirect('mulia');
        if ($this->session->userdata('role') == 'vendor') redirect('vendor');
        $this->load->view('login_view');
    }
    public function login() {
        $username = trim((string) $this->input->post('username', TRUE));
        $password = (string) $this->input->post('password');

        $user = $this->db->get_where('users', ['username' => $username])->row();

        if ($user && password_verify($password, $user->password)) {
            $this->session->set_userdata([
                'user_id'      => $user->id,
                'username'     => $user->username,
                'nama_lengkap' => $user->nama_lengkap,
                'role'         => $user->role,
                'vendor_id'    => $user->vendor_id
            ]);
            redirect($user->role == 'mulia' ? 'mulia' : 'vendor');
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('auth');
        }
    }

    public function logout(){
        $this->session->sess_destroy();
        redirect('auth');
    }
}
