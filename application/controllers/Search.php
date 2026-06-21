<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_search');
    }

    public function results() {
        $keyword = $this->input->post('keyword');
        $data['results'] = $this->m_search->searchData($keyword);
    }
}