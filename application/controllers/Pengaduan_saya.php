<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaduan_saya extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_transaksi');
		$this->load->model('m_kategori');
	}

	public function index()
	{
		$data = array(
			'title' => 'Pesanan Saya',
			'pengaduan' => $this->m_transaksi->pengaduan(),
			'pengaduan_diproses' => $this->m_transaksi->pengaduan_diproses(),
			'pengaduan_dikirim' => $this->m_transaksi->pengaduan_dikirim(),
			'pengaduan_selesai' => $this->m_transaksi->pengaduan_selesai(),
			'kategori'=> $this->m_kategori->get_all_data(),
			'isi' => 'v_pengaduan_saya',
		);
		$this->load->view('layout/v_wrapper_frontend_khusus', $data, FALSE);
	}

	public function diterima($id_pengaduan)
	{
			$data = array(
			'id_pengaduan' => $id_pengaduan,
			'status' => '4',
			);
			$this->m_transaksi->update_status($data);
			$this->session->set_flashdata('pesan', 'Pesanan Telah Di Terima');
			redirect('pengaduan_saya');
	}

}