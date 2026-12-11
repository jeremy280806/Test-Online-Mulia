<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor extends CI_Controller {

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
        if ($this->input->method() !== 'post') redirect('vendor');

        $vendor_id       = $this->session->userdata('vendor_id');
        $nomor_tagihan   = trim((string) $this->input->post('nomor_tagihan', TRUE));
        $tanggal_tagihan = trim((string) $this->input->post('tanggal_tagihan', TRUE));
        $nama_items      = (array) $this->input->post('nama_item', TRUE);
        $besar_items     = (array) $this->input->post('besar_item');

        if ($nomor_tagihan === '' || $tanggal_tagihan === '') {
            $this->session->set_flashdata('error', 'Nomor tagihan dan tanggal tagihan wajib diisi.');
            redirect('vendor');
        }

        if ($this->Tagihan_model->nomor_exists($nomor_tagihan)) {
            $this->session->set_flashdata('error', 'Nomor tagihan "' . html_escape($nomor_tagihan) . '" sudah digunakan.');
            redirect('vendor');
        }

        $valid_items = [];
        $count = min(count($nama_items), count($besar_items));
        for ($i = 0; $i < $count; $i++) {
            $nama  = trim((string) $nama_items[$i]);
            $besar = $besar_items[$i];
            if ($nama !== '' && is_numeric($besar) && (float) $besar > 0) {
                $valid_items[] = [
                    'nama_item'  => $nama,
                    'besar_item' => (float) $besar
                ];
            }
        }

        if (empty($valid_items)) {
            $this->session->set_flashdata('error', 'Minimal harus ada 1 item tagihan dengan nominal lebih dari 0.');
            redirect('vendor');
        }

        $config['upload_path']   = APPPATH . 'uploads/';
        $config['allowed_types'] = 'pdf|jpg|jpeg|png|doc|docx|xls|xlsx';
        $config['max_size']      = 5120; // 5MB
        $config['encrypt_name']  = TRUE; // Nama file diacak agar tidak bisa ditebak

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_lampiran')) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect('vendor');
        }

        $upload_data = $this->upload->data();

        $this->db->trans_start();
        $this->db->insert('tagihan', [
            'nomor_tagihan'   => $nomor_tagihan,
            'vendor_id'       => $vendor_id,
            'tanggal_tagihan' => $tanggal_tagihan,
            'file_lampiran'   => $upload_data['file_name'],
            'nama_file_asli'  => $upload_data['orig_name'],
            'status'          => 'draft'
        ]);
        $tagihan_id = $this->db->insert_id();

        foreach ($valid_items as $item) {
            $this->db->insert('tagihan_detail', [
                'tagihan_id' => $tagihan_id,
                'nama_item'  => $item['nama_item'],
                'besar_item' => $item['besar_item']
            ]);
        }

        $this->Tagihan_model->hitung_ulang_total($tagihan_id);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            @unlink(APPPATH . 'uploads/' . $upload_data['file_name']);
            $this->session->set_flashdata('error', 'Gagal menyimpan tagihan. Silakan coba lagi.');
            redirect('vendor');
        }

        redirect('vendor/detail/' . $tagihan_id);
    }

    public function detail($id) {
        $vendor_id = $this->session->userdata('vendor_id');
        $tagihan   = $this->Tagihan_model->get_tagihan_by_id($id);

        if (!$tagihan || $tagihan->vendor_id != $vendor_id) show_404();

        $data['tagihan'] = $tagihan;
        $data['items']   = $this->Tagihan_model->get_items($id);
        $this->load->view('vendor_detail', $data);
    }

    public function tambah_item($id) {
        if ($this->input->method() !== 'post') redirect('vendor/detail/' . $id);

        $vendor_id = $this->session->userdata('vendor_id');
        $tagihan   = $this->Tagihan_model->get_tagihan_by_id($id);

        if (!$tagihan || $tagihan->vendor_id != $vendor_id) show_404();
        if ($tagihan->status == 'verified') {
            show_error('Tagihan sudah dikonfirmasi dan tidak dapat diubah.', 403);
        }

        $nama_item  = trim((string) $this->input->post('nama_item', TRUE));
        $besar_item = $this->input->post('besar_item');

        if ($nama_item === '' || !is_numeric($besar_item) || (float) $besar_item <= 0) {
            $this->session->set_flashdata('error', 'Nama item wajib diisi dan nominal harus lebih dari 0.');
            redirect('vendor/detail/' . $id);
        }

        $this->db->insert('tagihan_detail', [
            'tagihan_id' => $id,
            'nama_item'  => $nama_item,
            'besar_item' => (float) $besar_item
        ]);
        $this->Tagihan_model->hitung_ulang_total($id);
        redirect('vendor/detail/' . $id);
    }

    public function hapus_item($detail_id, $tagihan_id) {
        $vendor_id = $this->session->userdata('vendor_id');
        $tagihan   = $this->Tagihan_model->get_tagihan_by_id($tagihan_id);

        if (!$tagihan || $tagihan->vendor_id != $vendor_id) show_404();
        if ($tagihan->status == 'verified') {
            show_error('Tagihan sudah dikonfirmasi dan tidak dapat diubah.', 403);
        }

        $this->db->delete('tagihan_detail', ['id' => $detail_id, 'tagihan_id' => $tagihan_id]);
        $this->Tagihan_model->hitung_ulang_total($tagihan_id);
        redirect('vendor/detail/' . $tagihan_id);
    }

    public function konfirmasi($id) {
        if ($this->input->method() !== 'post') redirect('vendor/detail/' . $id);

        $vendor_id = $this->session->userdata('vendor_id');
        $tagihan   = $this->Tagihan_model->get_tagihan_by_id($id);

        if (!$tagihan || $tagihan->vendor_id != $vendor_id) show_404();

        if ($tagihan->status == 'verified') {
            redirect('vendor/detail/' . $id);
        }

        $items = $this->Tagihan_model->get_items($id);
        if (empty($items)) {
            $this->session->set_flashdata('error', 'Tagihan harus memiliki minimal 1 item sebelum dikonfirmasi.');
            redirect('vendor/detail/' . $id);
        }

        $this->db->where('id', $id)->update('tagihan', [
            'status'      => 'verified',
            'verified_at' => date('Y-m-d H:i:s')
        ]);
        $this->session->set_flashdata('success', 'Tagihan berhasil dikonfirmasi dan dikunci permanen.');
        redirect('vendor/detail/' . $id);
    }

    public function download($id) {
        $vendor_id = $this->session->userdata('vendor_id');
        $tagihan   = $this->Tagihan_model->get_tagihan_by_id($id);

        if (!$tagihan || $tagihan->vendor_id != $vendor_id || empty($tagihan->file_lampiran)) {
            show_404();
        }

        $path = APPPATH . 'uploads/' . $tagihan->file_lampiran;
        if (!file_exists($path)) show_404();

        force_download($tagihan->nama_file_asli ?: $tagihan->file_lampiran, file_get_contents($path));
    }
}
