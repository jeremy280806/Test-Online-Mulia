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

    public function buat_tagihan() {
        $vendor_id = $this->session->userdata('vendor_id');

        $config['upload_path']   = APPPATH . 'uploads/';
        $config['allowed_types'] = 'pdf|jpg|jpeg|png|doc|docx|xls|xlsx';
        $config['max_size']      = 5120; 
        $config['encrypt_name']  = TRUE; 

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_lampiran')) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect('vendor');
        }

    $upload_data = $this->upload->data();

        $this->db->insert('tagihan', [
            'nomor_tagihan'   => $this->input->post('nomor_tagihan', TRUE),
            'vendor_id'       => $vendor_id,
            'tanggal_tagihan' => $this->input->post('tanggal_tagihan', TRUE),
            'file_lampiran'   => $upload_data['file_name'],
            'nama_file_asli'  => $upload_data['orig_name'],
            'status'          => 'draft'
        ]);
        $tagihan_id = $this->db->insert_id();

        $nama_items  = $this->input->post('nama_item');
        $besar_items = $this->input->post('besar_item');

        for ($i = 0; $i < count($nama_items); $i++) {
            if (!empty($nama_items[$i]) && $besar_items[$i] > 0) {
                $this->db->insert('tagihan_detail', [
                    'tagihan_id' => $tagihan_id,
                    'nama_item'  => $nama_items[$i],
                    'besar_item' => $besar_items[$i]
                ]);
            }
        }

        $this->Tagihan_model->hitung_ulang_total($tagihan_id);
        redirect('vendor/detail/' . $tagihan_id);
    }

    public function detail($id) {
        $vendor_id = $this->session->userdata('vendor_id');
        $tagihan = $this->Tagihan_model->get_tagihan_by_id($id);

        if (!$tagihan || $tagihan->vendor_id != $vendor_id) show_404();

        $data['tagihan'] = $tagihan;
        $data['items']   = $this->Tagihan_model->get_items($id);
        $this->load->view('vendor_detail', $data);
    }

    public function tambah_item($id) {
        $vendor_id = $this->session->userdata('vendor_id');
        $tagihan = $this->Tagihan_model->get_tagihan_by_id($id);

        if (!$tagihan || $tagihan->vendor_id != $vendor_id || $tagihan->status == 'verified') {
            show_error('Tagihan sudah dikonfirmasi dan tidak dapat diubah.', 403);
        }

        $this->db->insert('tagihan_detail', [
            'tagihan_id' => $id,
            'nama_item'  => $this->input->post('nama_item', TRUE),
            'besar_item' => $this->input->post('besar_item', TRUE)
        ]);
        $this->Tagihan_model->hitung_ulang_total($id);
        redirect('vendor/detail/' . $id);
    }
    
}