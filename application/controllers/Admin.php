<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_admin');
		$this->load->model('m_pesanan_masuk');
		$this->load->model('m_pengaduan');
	}

	public function index()
	{
		$data = array(
			'title' => 'Dashboard',
			'total_pesanan' => $this->m_admin->total_pesanan(),
			'total_barang' => $this->m_admin->total_barang(),
			'total_kategori' => $this->m_admin->total_kategori(),
			// 'total_pengaduan' => $this->m_admin->total_pengaduan(),
			'isi' => 'v_admin'
		);
		$this->load->view('layout/v_wrapper_backend', $data, FALSE);
	}

	public function setting()
	{
    	$this->form_validation->set_rules('nama_toko', 'Nama Toko', 'required');
    	$this->form_validation->set_rules('lokasi', 'Lokasi', 'required');
    	$this->form_validation->set_rules('alamat', 'Alamat', 'required');
    	$this->form_validation->set_rules('no_telpon', 'No Telpon', 'required');

    	if ($this->form_validation->run() == FALSE){

        	$data = array(
            	'title'   => 'Setting',
            	'setting' => $this->m_admin->data_setting(),
            	'isi'     => 'v_setting'
        	);

        	$this->load->view('layout/v_wrapper_backend', $data, FALSE);

    	} else {

        	$data = array(
            	'id'        => 1,
            	'lokasi'    => $this->input->post('lokasi'),
            	'nama_toko' => $this->input->post('nama_toko'),
            	'alamat'    => $this->input->post('alamat'),
            	'no_telpon' => $this->input->post('no_telpon'),
        	);

        $this->m_admin->edit($data);

        $this->session->set_flashdata('pesan', 'Settingan Berhasil Diganti !!!');

        redirect('admin/setting');
    	}
	}

	public function pesanan_masuk()
	{
		$data = array(
			'title' => 'Pesanan Masuk',
			'pesanan' => $this->m_pesanan_masuk->pesanan(),
			'pesanan_diproses' => $this->m_pesanan_masuk->pesanan_diproses(),
			'pesanan_dikirim' => $this->m_pesanan_masuk->pesanan_dikirim(),
			'pesanan_selesai' => $this->m_pesanan_masuk->pesanan_selesai(),
			'isi' => 'v_pesanan_masuk'
		);
		$this->load->view('layout/v_wrapper_backend', $data, FALSE);
	}

	public function pengaduan()
	{
		$data = array(
			'title' => 'Pengaduan',
			'pengaduan' => $this->m_pengaduan->get_all_data(),
			'pengaduan_diproses' => $this->m_pengaduan->pengaduan_diproses(),
			'pengaduan_dikirim' => $this->m_pengaduan->pengaduan_dikirim(),
			'pengaduan_selesai' => $this->m_pengaduan->pengaduan_selesai(),
			'isi' => 'v_pengaduan'
		);
		$this->load->view('layout/v_wrapper_backend', $data, FALSE);
	}

	public function proses($id_transaksi)
	{
		$data = array(
			'id_transaksi' => $id_transaksi,
			'status_order' => '1',
		);
		$this->m_pesanan_masuk->update_order($data);
		$this->session->set_flashdata('pesan', 'Pesanan Berhasil Di Proses/Di Kemas');
		redirect('admin/pesanan_masuk');
	}

	public function kirim($id_transaksi)
	{
		$data = array(
			'id_transaksi' => $id_transaksi,
			'no_resi' => $this->input->post('no_resi'),
			'status_order' => '2',
		);
		$this->m_pesanan_masuk->update_order($data);
		$this->session->set_flashdata('pesan', 'Pesanan Berhasil Di Kirim');
		redirect('admin/pesanan_masuk');
	}

	public function pengaduan_diproses($id_pengaduan){
        $data = array(
            'id_pengaduan' => $id_pengaduan,
            'status' => '2',
        );
        $this->m_pengaduan->update_order($data);
        $this->session->set_flashdata('pesan', 'Pesanan Berhasil Di Proses/Di Kemas');
        redirect('admin/pengaduan');
    }

    public function pengaduan_dikirim($id_pengaduan)
    {
        $data = array(
            'id_pengaduan' => $id_pengaduan,
            'respon' => $this->input->post('respon'),
            'status' => '3',
        );
        $this->m_pengaduan->update_order($data);
        $this->session->set_flashdata('pesan', 'Pesanan Berhasil Di Kirim');
        redirect('admin/pengaduan');
    }
}
