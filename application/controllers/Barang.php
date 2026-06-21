<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_barang');
		$this->load->model('m_kategori');
	}

	public function index()
	{
		$data = array(
			'title' => 'Barang',
			'barang' => $this->m_barang->get_all_data(),
			'isi' => 'barang/v_barang',
		);
		$this->load->view('layout/v_wrapper_backend', $data, FALSE);
	}

	public function add()
	{
		$this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required', array('required' => '%s Harus Diisi !!!'));
		$this->form_validation->set_rules('id_kategori', 'Kategori', 'required', array('required' => '%s Harus Diisi !!!'));
		$this->form_validation->set_rules('harga_barang', 'Harga', 'required', array('required' => '%s Harus Diisi !!!'));
		$this->form_validation->set_rules('berat', 'Berat', 'required', array('required' => '%s Harus Diisi !!!'));
		$this->form_validation->set_rules('deskripsi_barang', 'Deskripsi', 'required', array('required' => '%s Harus Diisi !!!'));

		if ($this->form_validation->run() == TRUE) {
			$config['upload_path'] = './assets/gambar/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg|ico|jfif';
			$config['max_size']     = '4000';

			$this->upload->initialize($config);

			$field_name = "gambar_barang";
			if (!$this->upload->do_upload($field_name)) {
				$data = array(
					'title' => 'Tambah Barang',
					'kategori' => $this->m_kategori->get_all_data(),
					'error_upload' => $this->upload->display_errors(),
					'isi' => 'barang/v_add',
				);
				$this->load->view('layout/v_wrapper_backend', $data, FALSE);
			} else {
				$upload_data = array('uploads' => $this->upload->data());
				$config['image_library'] = 'gd2';
				$config['source_image'] = './assets/shop/img/' . $upload_data['uploads']['file_name'];
				$this->load->library('image_lib', $config);
				$data = array(
					'nama_barang' => $this->input->post('nama_barang'),
					'id_kategori' => $this->input->post('id_kategori'),
					'harga_barang' => $this->input->post('harga_barang'),
					'berat' => $this->input->post('berat'),
					'stok' =>  $this->input->post('stok'),
					'deskripsi_barang' => $this->input->post('deskripsi_barang'),
					'gambar_barang' => $upload_data['uploads']['file_name']
				);
				$this->m_barang->add($data);
				$this->session->set_flashdata('pesan', 'Data Berhasil Ditambahkan !!!');
				redirect('barang');
			}
		}

		$data = array(
			'title' => 'Tambah Barang',
			'kategori' => $this->m_kategori->get_all_data(),
			'isi' => 'barang/v_add',
		);
		$this->load->view('layout/v_wrapper_backend', $data, FALSE);
	}

	public function edit($id_barang = NULL)
	{
		$this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required', array('required' => '%s Harus Diisi !!!'));
		$this->form_validation->set_rules('id_kategori', 'Kategori', 'required', array('required' => '%s Harus Diisi !!!'));
		$this->form_validation->set_rules('harga_barang', 'Harga', 'required', array('required' => '%s Harus Diisi !!!'));
		$this->form_validation->set_rules('berat', 'Berat', 'required', array('required' => '%s Harus Diisi !!!'));
		$this->form_validation->set_rules('deskripsi_barang', 'Deskripsi', 'required', array('required' => '%s Harus Diisi !!!'));

		if ($this->form_validation->run() == TRUE) {
			$config['upload_path'] = './assets/shop/img/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg|ico|jfif';
			$config['max_size']     = '4000';

			$this->upload->initialize($config);

			$field_name = "gambar_barang";
			if (!$this->upload->do_upload($field_name)) {
				$data = array(
					'title' => 'Edit Barang',
					'kategori' => $this->m_kategori->get_all_data(),
					'barang' => $this->m_barang->get_data($id_barang),
					'berat' => $this->input->post('berat'),
					'stok' => $this->input->post('stok'),
					'error_upload' => $this->upload->display_errors(),
					'isi' => 'barang/v_edit',
				);
				$this->load->view('layout/v_wrapper_backend', $data, FALSE);
			} else {
				//hapus gambar
				$barang = $this->m_barang->get_data($id_barang);
				if ($barang->gambar_barang != "") {
					unlink('./assets/gambar/' .$barang->gambar_barang);
				}
				$upload_data = array('uploads' => $this->upload->data());
				$config['image_library'] = 'gd2';
				$config['source_image'] = './assets/gambar/' . $upload_data['uploads']['file_name'];
				$this->load->library('image_lib', $config);
				$data = array(
					'id_barang' => $id_barang,
					'nama_barang' => $this->input->post('nama_barang'),
					'id_kategori' => $this->input->post('id_kategori'),
					'harga_barang' => $this->input->post('harga_barang'),
					'berat' => $this->input->post('berat'),
					'stok' => $this->input->post('stok'),
					'deskripsi_barang' => $this->input->post('deskripsi_barang'),
					'gambar_barang' => $upload_data['uploads']['file_name']
				);
				$this->m_barang->edit($data);
				$this->session->set_flashdata('pesan', 'Data Berhasil Diedit !!!');
				redirect('barang');
			}

			// Jika Tanpa Gambar
			$data = array(
					'id_barang' => $id_barang,
					'nama_barang' => $this->input->post('nama_barang'),
					'id_kategori' => $this->input->post('id_kategori'),
					'harga_barang' => $this->input->post('harga_barang'),
					'berat' => $this->input->post('berat'),
					'stok' => $this->input->post('stok'),
					'deskripsi_barang' => $this->input->post('deskripsi_barang'),
				);
				$this->m_barang->edit($data);
				$this->session->set_flashdata('pesan', 'Data Berhasil Diedit !!!');
				redirect('barang');
		}

		$data = array(
			'title' => 'Edit Barang',
			'kategori' => $this->m_kategori->get_all_data(),
			'barang' => $this->m_barang->get_data($id_barang),
			'isi' => 'barang/v_edit',
		);
		$this->load->view('layout/v_wrapper_backend', $data, FALSE);
	}

	//delete item
	public function delete($id_barang = NULL)
	{
		//hapus gambar
		$barang = $this->m_barang->get_data($id_barang);
		if ($barang->gambar_barang != "") {
			unlink('./assets/gambar/' . $barang->gambar_barang);
		}

		//end hapus gambar
		$data = array('id_barang' => $id_barang);
		$this->m_barang->delete($data);
		$this->session->set_flashdata('pesan', 'Data Berhasil Dihapus !!!');
		redirect('barang');
	}

	public function tambah_stok($id_barang)
    {
        $stok = $this->input->post('stok');

        if ($stok_tambahan > 0) {
            $this->barang_model->tambahStok($id_barang, $stok_tambahan);
            redirect('barang/detail/' . $id_barang);
        } else {
            // Handle error jika stok_tambahan tidak valid
            // Misalnya tampilkan pesan error atau redirect ke halaman lain
        }
    }
}
