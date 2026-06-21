<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search_model extends CI_Model {

    public function searchData($keyword) {
        $this->db->like('nama_barang', $keyword);
        $this->db->or_like('kategori', $keyword);
        return $this->db->get('tbl_barang')->result_array();
    }
}