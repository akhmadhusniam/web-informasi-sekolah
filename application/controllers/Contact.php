<?php
class Contact extends CI_Controller{
  function __construct(){
		parent::__construct();
      $this->load->model('m_kontak');
      $this->load->model('m_pengunjung');
  		$this->m_pengunjung->count_visitor();
	}
	function index(){
		  $this->load->view('depan/v_contact');
	}

  function kirim_pesan(){
      // tanpa ini, membuka alamatnya saja (atau bot) sudah menyimpan pesan kosong
      $this->load->library('form_validation');
      $this->form_validation->set_rules('xnama','Nama','trim|required|max_length[40]');
      $this->form_validation->set_rules('xemail','Email','trim|required|valid_email|max_length[60]');
      $this->form_validation->set_rules('xphone','Nomor telepon','trim|required|max_length[20]');
      $this->form_validation->set_rules('xmessage','Pesan','trim|required|max_length[5000]');
      if(!$this->form_validation->run()){
          $this->session->set_flashdata('gagal','Pesan belum terkirim. Semua isian wajib diisi, email harus benar, dan pesan paling banyak 5000 huruf.');
          redirect('contact');
      }
      $nama=htmlspecialchars($this->input->post('xnama',TRUE),ENT_QUOTES);
      $email=htmlspecialchars($this->input->post('xemail',TRUE),ENT_QUOTES);
      $kontak=htmlspecialchars($this->input->post('xphone',TRUE),ENT_QUOTES);
      $pesan=htmlspecialchars($this->input->post('xmessage',TRUE),ENT_QUOTES);
      $this->m_kontak->kirim_pesan($nama,$email,$kontak,$pesan);
      echo $this->session->set_flashdata('msg','<p><strong> NB: </strong> Terima Kasih Telah Menghubungi Kami.</p>');
      redirect('contact');
  }
}
