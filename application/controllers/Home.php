<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_home');
		$this->load->model('m_kategori');
	}

	public function index()
	{
		$data = array(
			'title' => 'Home',
			'barang'=> $this->m_home->get_all_data(),
			'kategori'=> $this->m_kategori->get_all_data(),
			'isi' => 'v_home',
		);
		$this->load->view('layout/v_wrapper_frontend_khusus', $data, FALSE);
	}
	public function kategori($id_kategori)
	{
		$kategori = $this->m_home->kategori($id_kategori);
		$data = array(
			'title' => 'Kategori Barang : '. $kategori->nama_kategori,
			'barang'=> $this->m_home->get_all_data_barang($id_kategori),
			'kategori' => $this->m_kategori->get_all_data(),
			'isi' => 'v_kategori_barang',
		);
		$this->load->view('layout/v_wrapper_frontend_khusus', $data, FALSE);
	}
	public function detail_barang($id_barang)
	{
		$data = array(
			'title' => 'Detail Barang',
			'gambar' => $this->m_home->gambar_barang($id_barang),
			'barang'=> $this->m_home->detail_barang($id_barang),
			'kategori' => $this->m_kategori->get_all_data(),
			'isi' => 'v_detail_barang',
		);
		$this->load->view('layout/v_wrapper_frontend_khusus', $data, FALSE);
	}
	public function search()
	{
    $keyword = $this->input->post('keyword');
    
    $data = array(
        'title' => 'Search',
        'barang' => $this->m_home->search_data($keyword),
        'kategori' => $this->m_kategori->get_all_data(),
        'isi' => 'v_search',
    );
    $this->load->view('layout/v_wrapper_frontend_khusus', $data, FALSE);
	}
}
