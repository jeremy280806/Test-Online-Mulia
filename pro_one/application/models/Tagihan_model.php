<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tagihan_model extends CI_Model {

    // Ambil tagihan khusus milik vendor tertentu
    public function get_by_vendor($vendor_id) {
        $this->db->select('tagihan.*, vendors.nama_vendor, vendors.kode_vendor');
        $this->db->from('tagihan');
        $this->db->join('vendors', 'vendors.id = tagihan.vendor_id');
        $this->db->where('tagihan.vendor_id', $vendor_id);
        $this->db->order_by('tagihan.id', 'DESC');
        return $this->db->get()->result();
    }

    // Ambil semua tagihan yang sudah dikonfirmasi (verified) untuk Mulia Industry
    public function get_all_verified($tgl_awal = null, $tgl_akhir = null) {
        $this->db->select('tagihan.*, vendors.nama_vendor, vendors.kode_vendor, vendors.alamat_vendor');
        $this->db->from('tagihan');
        $this->db->join('vendors', 'vendors.id = tagihan.vendor_id');
        $this->db->where('tagihan.status', 'verified');
        if (!empty($tgl_awal)) {
            $this->db->where('tagihan.tanggal_tagihan >=', $tgl_awal);
        }
        if (!empty($tgl_akhir)) {
            $this->db->where('tagihan.tanggal_tagihan <=', $tgl_akhir);
        }
        $this->db->order_by('tagihan.tanggal_tagihan', 'DESC');
        return $this->db->get()->result();
    }

    public function get_chart_vendor($tgl_awal = null, $tgl_akhir = null) {
        $where_tanggal = "";
        $params = [];
        if (!empty($tgl_awal)) {
            $where_tanggal .= " AND t.tanggal_tagihan >= ? ";
            $params[] = $tgl_awal;
        }
        if (!empty($tgl_akhir)) {
            $where_tanggal .= " AND t.tanggal_tagihan <= ? ";
            $params[] = $tgl_akhir;
        }

        $sql = "SELECT v.nama_vendor, COALESCE(SUM(t.total_tagihan), 0) AS total
                FROM vendors v
                LEFT JOIN tagihan t ON t.vendor_id = v.id AND t.status = 'verified' $where_tanggal
                GROUP BY v.id, v.nama_vendor
                ORDER BY v.nama_vendor ASC";
        return $this->db->query($sql, $params)->result();
    }

    public function nomor_exists($nomor_tagihan) {
        return $this->db->where('nomor_tagihan', $nomor_tagihan)->count_all_results('tagihan') > 0;
    }

    public function get_tagihan_by_id($id) {
        $this->db->select('tagihan.*, vendors.nama_vendor, vendors.kode_vendor, vendors.alamat_vendor');
        $this->db->from('tagihan');
        $this->db->join('vendors', 'vendors.id = tagihan.vendor_id');
        $this->db->where('tagihan.id', $id);
        return $this->db->get()->row();
    }

    public function get_items($tagihan_id) {
        return $this->db->get_where('tagihan_detail', ['tagihan_id' => $tagihan_id])->result();
    }

    public function get_items_grouped($tagihan_ids) {
        if (empty($tagihan_ids)) {
            return [];
        }
        $rows = $this->db->where_in('tagihan_id', $tagihan_ids)->get('tagihan_detail')->result();
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row->tagihan_id][] = $row;
        }
        return $grouped;
    }

    public function hitung_ulang_total($tagihan_id) {
        $this->db->select_sum('besar_item');
        $row = $this->db->get_where('tagihan_detail', ['tagihan_id' => $tagihan_id])->row();
        $total = $row->besar_item ? $row->besar_item : 0;
        $this->db->where('id', $tagihan_id)->update('tagihan', ['total_tagihan' => $total]);
    }
}
