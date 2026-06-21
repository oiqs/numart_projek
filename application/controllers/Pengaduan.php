<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaduan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_pengaduan');
    }
    
    public function index() {
        $data = array(
            'title' => 'Pengaduan',
            'isi' => 'v_pengaduan',
        );
        $this->load->view('layout/v_wrapper_backend', $data, FALSE);
    }
    
    public function komplain() {

        $this->pelanggan_login->proteksi_halaman();
        $this->form_validation->set_rules('nama_pengadu', 'Nama Pengadu', 'required', array('required' => '%s Harus Diisi !!!'));

        if ($this->form_validation->run() == TRUE) {
            $config['upload_path'] = './assets/foto/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|ico|jfif';
            $config['max_size']     = '4000';

            $this->upload->initialize($config);

            $field_name = "foto";
            if (!$this->upload->do_upload($field_name)) {
                $data = array(
                    'title' => 'Pengaduan',
                    'pengaduan' => $this->m_pengaduan->detail_pengaduan($id_pengaduan),
                    'error_upload' => $this->upload->display_errors(),
                    'isi' => 'v_komplain',
                );
                $this->load->view('v_komplain', $data, FALSE);
            } else {
                $upload_data = array('uploads' => $this->upload->data());
                $config['image_library'] = 'gd2';
                $config['source_image'] = './assets/foto/' . $upload_data['uploads']['file_name'];
                $this->load->library('image_lib', $config);
                $data = array(
                    'id_pelanggan' => $this->session->userdata('id_pelanggan'),
                    'nama_pengadu' => $this->input->post('nama_pengadu'),
                    'email_pengadu' => $this->input->post('email_pengadu'),
                    'judul' => $this->input->post('judul'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'foto' => $upload_data['uploads']['file_name'],
                    'tanggal_pengaduan' => date('Y-m-d H:i:s'),
                    'status' => '1',
                );
                $this->m_pengaduan->simpan_pengaduan($data);
                $this->session->set_flashdata('pesan', 'Bukti Pembayaran Berhasil Di Upload !!!');
                redirect('home');
            }
        }

        $data = array(
            'title' => 'Pengaduan',
            'pengaduan' => $this->m_pengaduan->get_all_data(),
            'isi' => 'v_komplain',
        );
        $this->load->view('v_komplain', $data, FALSE);
    }
    
    //  public function detail_pengaduan() {
    //     //  Simpan pengaduan dan foto
    //      $config['upload_path'] = './assets/gambar/';
    //      $config['allowed_types'] = 'gif|jpg|png|jpeg|ico|jfif';
    //      $config['max_size'] = 4000;
        
    //      $this->upload->initialize($config);

    //         $field_name = "gambar_barang";
        
    //      if (!$this->upload->do_upload($field_name)) {
    //          $data = array(
    //                  'title' => 'Detail Pengaduan',
    //                  'pengaduan' => $this->m_pengaduan->get_all_data(),
    //                  'error_upload' => $this->upload->display_errors(),
    //                  'isi' => 'v_detail_pengaduan',
    //              );
    //              $this->load->view('layout/v_wrapper_backend', $data, FALSE);

    //          } else { 
    //             $data = [
    //              'nama_pengadu' => $this->input->post('nama_pengadu'),
    //              'email_pengadu' => $this->input->post('email_pengadu'),
    //              'judul' => $this->input->post('judul'),
    //              'deskripsi' => $this->input->post('deskripsi'),
    //              'foto' => $this->upload->data('file_name'),
    //              'tanggal_pengaduan' => date('Y-m-d H:i:s'),
    //              'status' => 'belum ditindak'
    //          ];
            
    //          $id_pengaduan = $this->m_pengaduan->simpan_pengaduan($data);
            
    //          redirect('pengaduan/show/' . $id_pengaduan);

    //      }
    // }
    
    // public function respon($data) {
    //     if ($this->form_validation->run() == TRUE) {
    //         $config['upload_path'] = './assets/foto/';
    //         $config['allowed_types'] = 'gif|jpg|png|jpeg|ico|jfif';
    //         $config['max_size']     = '4000';

    //         $this->upload->initialize($config);

    //         $field_name = "foto";
    //         if (!$this->upload->do_upload($field_name)) {
    //             $data = array(
    //                 'title' => 'Edit Barang',
    //                 'pengaduan' => $this->m_pengaduan->get_all_data(),
    //                 'error_upload' => $this->upload->display_errors(),
    //                 'isi' => 'v_detail_pengaduan',
    //             );
    //             $this->load->view('layout/v_wrapper_backend', $data, FALSE);
    //         } else {
    //             // Jika Tanpa Gambar
    //             $data = array(
    //                 'id' => $id,
    //                 'id_pengaduan' => $id_pengaduan,
    //                 'isi_respon' => $this->input->post('isi_respon'),
    //                 'tanggal_respon' => $this->input->post('tanggal_respon'),
    //             );
    //             $this->m_pengaduan->simpan_respon($data);
    //             $this->session->set_flashdata('pesan', 'Data Berhasil Diedit !!!');
    //             redirect('pengaduan');
    //         }
    //     }

    //     $data = array(
    //         'title' => 'Edit Barang',
    //         'pengaduan' => $this->m_pengaduan->get_all_data(),
    //         'isi' => 'v_detail_pengaduan',
    //     );
    //     $this->load->view('layout/v_wrapper_backend', $data, FALSE);
    // }
    
    // public function respon($id_pengaduan) {
    //     // Simpan respon
    //     $data = [
    //         'id_pengaduan' => $id_pengaduan,
    //         'isi_respon' => $this->input->post('isi_respon'),
    //         'tanggal_respon' => date('Y-m-d H:i:s')
    //     ];
        
    //     $this->m_pengaduan->simpan_respon($data);
        
    //     // Ubah status pengaduan menjadi "sudah ditindak"
    //     $this->db->set('status', 'sudah ditindak');
    //     $this->db->where('id', $id_pengaduan);
    //     $this->db->update('pengaduan');
        
    //     redirect('pengaduan/show/' . $id_pengaduan);
    // }
}
?>
