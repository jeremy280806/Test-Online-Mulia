<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mulia extends CI_Controller{
    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'mulia') redirect('auth');
        $this->load->model('Tagihan_model');
    }

    public function index() {
        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');

        $data['tgl_awal']   = $tgl_awal;
        $data['tgl_akhir']  = $tgl_akhir;
        $data['tagihan']    = $this->Tagihan_model->get_all_verified($tgl_awal, $tgl_akhir);
        $data['chart_data'] = $this->Tagihan_model->get_chart_vendor($tgl_awal, $tgl_akhir);

        $this->load->view('mulia_dashboard', $data);
    }
}