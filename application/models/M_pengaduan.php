<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_pengaduan extends CI_Model {

    public function simpan_pengaduan($data)
    {
        $this->db->insert('tbl_pengaduan', $data);
    }
    
    public function get_all_data() {
        $this->db->select('*');
        $this->db->from('tbl_pengaduan');
        $this->db->where('status=1');
        $this->db->order_by('id_pengaduan', 'desc');
        return $this->db->get()->result();
    }

    public function get_data($id_pengaduan)
    {
        $this->db->select('*');
        $this->db->from('tbl_pengaduan');
        $this->db->where('id_pengaduan', $id_pengaduan);
        return $this->db->get()->row();
    }

    public function pengaduan_diproses()
    {
        $this->db->select('*');
        $this->db->from('tbl_pengaduan');
        $this->db->where('status=2');
        $this->db->order_by('id_pengaduan', 'desc');
        return $this->db->get()->result();
    }

    public function pengaduan_dikirim()
    {
        $this->db->select('*');
        $this->db->from('tbl_pengaduan');
        $this->db->where('status=3');
        $this->db->order_by('id_pengaduan', 'desc');
        return $this->db->get()->result();
    }

    public function pengaduan_selesai()
    {
        $this->db->select('*');
        $this->db->from('tbl_pengaduan');
        $this->db->where('status=4');
        $this->db->order_by('id_pengaduan', 'desc');
        return $this->db->get()->result();
    }

    public function detail_pengaduan($id_pengaduan)
    {
        $this->db->select('*');
        $this->db->from('tbl_pengaduan');
        $this->db->where('id_pengaduan', $id_pengaduan);
        return $this->db->get()->row();
    }
    
    public function update_order($data)
    {
        $this->db->where('id_pengaduan', $data['id_pengaduan']);
        $this->db->update('tbl_pengaduan', $data);
    }
}