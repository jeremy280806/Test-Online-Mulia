<?php
define('BASEPATH') OR exit('No direct script access allowed')

class Tagihan_model extends CI_Model{
    public function get_by_vendor($vendor_id) {
        $this->db->select('tagihan.*, vendors.nama_vendor, vendors.kode_vendor');
        $this->db->from('tagihan');
        $this->db->join('vendors', 'vendors.id = tagihan.vendor_id');
        $this->db->where('tagihan.vendor_id', $vendor_id);
        $this->db->order_by('tagihan.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_all_verified($tgl_awal = null, $tgl_akhir = null) {
        $this->db->select('tagihan.*, vendors.nama_vendor, vendors.kode_vendor');
        $this->db->from('tagihan');
        $this->db->join('vendors', 'vendors.id = tagihan.vendor_id');
        $this->db->where('tagihan.status', 'verified');
        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $this->db->where('tagihan.tanggal_tagihan >=', $tgl_awal);
            $this->db->where('tagihan.tanggal_tagihan <=', $tgl_akhir);
        }
        $this->db->order_by('tagihan.tanggal_tagihan', 'DESC');
        return $this->db->get()->result();
    }
}