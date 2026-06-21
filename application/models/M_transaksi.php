<?php 

defined('BASEPATH') or exit('No direct script access allowed');

class M_transaksi extends CI_Model
{
	public function simpan_transaksi($data)
	{
		$this->db->insert('tbl_transaksi', $data);
	}

	public function simpan_rinci_transaksi($data_rinci)
	{
		$this->db->insert('tbl_rinci_transaksi', $data_rinci);
	}
	public function belum_bayar()
	{
		$this->db->select('*');
		$this->db->from('tbl_transaksi');
		$this->db->where('id_pelanggan', $this->session->userdata('id_pelanggan'));
		$this->db->order_by('id_transaksi', 'desc');
		$this->db->where('status_order=0');
		return $this->db->get()->result();
	}

	public function diproses()
	{
		$this->db->select('*');
		$this->db->from('tbl_transaksi');
		$this->db->where('id_pelanggan', $this->session->userdata('id_pelanggan'));
		$this->db->order_by('id_transaksi', 'desc');
		$this->db->where('status_order=1');
		return $this->db->get()->result();
	}

	public function dikirim()
	{
		$this->db->select('*');
		$this->db->from('tbl_transaksi');
		$this->db->where('id_pelanggan', $this->session->userdata('id_pelanggan'));
		$this->db->order_by('id_transaksi', 'desc');
		$this->db->where('status_order=2');
		return $this->db->get()->result();
	}

	public function selesai()
	{
		$this->db->select('*');
		$this->db->from('tbl_transaksi');
		$this->db->where('id_pelanggan', $this->session->userdata('id_pelanggan'));
		$this->db->order_by('id_transaksi', 'desc');
		$this->db->where('status_order=3');
		return $this->db->get()->result();
	}

	public function detail_pesanan($id_transaksi)
	{
		$this->db->select('*');
		$this->db->from('tbl_transaksi');
		$this->db->where('id_transaksi', $id_transaksi);
		return $this->db->get()->row();
	}

	public function rekening()
	{
		$this->db->select('*');
		$this->db->from('tbl_rekening');
		return $this->db->get()->result();
	}

	public function upload_bukti_bayar($data)
	{
		$this->db->where('id_transaksi', $data['id_transaksi']);
		$this->db->update('tbl_transaksi', $data);
	}

	public function pengaduan()
	{
    	$this->db->select('*');
    	$this->db->from('tbl_pengaduan');
    	$this->db->where('id_pelanggan', $this->session->userdata('id_pelanggan'));
    	$this->db->where('status', 4);
    	$this->db->order_by('id_pengaduan', 'desc');

    	return $this->db->get()->result();
	}

	public function pengaduan_diproses()
	{
		$this->db->select('*');
		$this->db->from('tbl_pengaduan');
		$this->db->where('id_pelanggan', $this->session->userdata('id_pelanggan'));
		$this->db->order_by('id_pengaduan', 'desc');
		$this->db->where('status=2');
		return $this->db->get()->result();
	}

	public function pengaduan_dikirim()
	{
		$this->db->select('*');
		$this->db->from('tbl_pengaduan');
		$this->db->where('id_pelanggan', $this->session->userdata('id_pelanggan'));
		$this->db->order_by('id_pengaduan', 'desc');
		$this->db->where('status=3');
		return $this->db->get()->result();
	}

	public function pengaduan_selesai()
	{
		$this->db->select('*');
		$this->db->from('tbl_pengaduan');
		$this->db->where('id_pelanggan', $this->session->userdata('id_pelanggan'));
		$this->db->order_by('id_pengaduan', 'desc');
		$this->db->where('status=4');
		return $this->db->get()->result();
	}

	public function update_status($data)
	{
		$this->db->where('id_pengaduan', $data['id_pengaduan']);
		$this->db->update('tbl_pengaduan', $data);
	}
}