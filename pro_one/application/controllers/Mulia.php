<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mulia extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'mulia') redirect('auth');
        $this->load->model('Tagihan_model');
    }

    public function index() {
        $tgl_awal  = $this->input->get('tgl_awal', TRUE);
        $tgl_akhir = $this->input->get('tgl_akhir', TRUE);

        $data['tgl_awal']   = $tgl_awal;
        $data['tgl_akhir']  = $tgl_akhir;
        $data['tagihan']    = $this->Tagihan_model->get_all_verified($tgl_awal, $tgl_akhir);
        $data['chart_data'] = $this->Tagihan_model->get_chart_vendor($tgl_awal, $tgl_akhir);

        $this->load->view('mulia_dashboard', $data);
    }

    public function detail($id) {
        $tagihan = $this->Tagihan_model->get_tagihan_by_id($id);
        if (!$tagihan || $tagihan->status != 'verified') {
            show_404();
        }

        $data['tagihan'] = $tagihan;
        $data['items']   = $this->Tagihan_model->get_items($id);
        $this->load->view('mulia_detail', $data);
    }

    public function export_excel() {
        $tgl_awal  = $this->input->get('tgl_awal', TRUE);
        $tgl_akhir = $this->input->get('tgl_akhir', TRUE);

        $tagihan = $this->Tagihan_model->get_all_verified($tgl_awal, $tgl_akhir);
        $ids = array_map(function($t) { return $t->id; }, $tagihan);

        $data['tagihan']   = $tagihan;
        $data['items_map'] = $this->Tagihan_model->get_items_grouped($ids);

        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Tagihan_Verified_Mulia_Industry.xls");
        $this->load->view('mulia_export_excel', $data);
    }

    public function export_csv() {
        $tgl_awal  = $this->input->get('tgl_awal', TRUE);
        $tgl_akhir = $this->input->get('tgl_akhir', TRUE);

        $tagihan   = $this->Tagihan_model->get_all_verified($tgl_awal, $tgl_akhir);
        $ids       = array_map(function($t) { return $t->id; }, $tagihan);
        $items_map = $this->Tagihan_model->get_items_grouped($ids);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Tagihan_Verified_Mulia_Industry.csv');

        $output = fopen('php://output', 'w');
        // UTF-8 BOM agar Excel langsung membaca karakter UTF-8 dengan benar
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['No', 'Nomor Tagihan', 'Tanggal Tagihan', 'Kode Vendor', 'Nama Vendor', 'Rincian Item', 'Total Tagihan', 'Status', 'Waktu Verifikasi']);

        $no = 1;
        foreach ($tagihan as $t) {
            $items = isset($items_map[$t->id]) ? $items_map[$t->id] : [];
            $rincian = [];
            foreach ($items as $it) {
                $rincian[] = $it->nama_item . ' (Rp ' . number_format($it->besar_item, 0, ',', '.') . ')';
            }
            fputcsv($output, [
                $no++,
                $t->nomor_tagihan,
                $t->tanggal_tagihan,
                $t->kode_vendor,
                $t->nama_vendor,
                implode('; ', $rincian),
                $t->total_tagihan,
                strtoupper($t->status),
                $t->verified_at
            ]);
        }
        fclose($output);
    }

    public function download($id) {
        $tagihan = $this->Tagihan_model->get_tagihan_by_id($id);
        if (!$tagihan || $tagihan->status != 'verified' || empty($tagihan->file_lampiran)) {
            show_404();
        }

        $path = APPPATH . 'uploads/' . $tagihan->file_lampiran;
        if (!file_exists($path)) show_404();

        force_download($tagihan->nama_file_asli ?: $tagihan->file_lampiran, file_get_contents($path));
    }
}
