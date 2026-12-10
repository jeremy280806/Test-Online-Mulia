<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'vendor') redirect('auth');
        $this->load->model('Tagihan_model');
    }

    public function index() {
        $vendor_id = $this->session->userdata('vendor_id');
        $data['tagihan'] = $this->Tagihan_model->get_by_vendor($vendor_id);
        $this->load->view('vendor_dashboard', $data);
    }    



}