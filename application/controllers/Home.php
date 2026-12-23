<?php
class Home extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->model('m_tulisan');
		$this->load->model('m_galeri');
		$this->load->model('m_pengumuman');
		$this->load->model('m_agenda');
		$this->load->model('m_prestasi');
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
	}
	function index(){
			$x['berita']=$this->m_tulisan->get_berita_home();
			$x['pengumuman']=$this->m_pengumuman->get_pengumuman_home();
			$x['galeri']=$this->m_galeri->get_galeri_home();
			$x['agenda']=$this->m_agenda->get_agenda_home();
			$x['prestasi']=$this->m_prestasi->get_prestasi_home();
			$this->load->view('depan/v_home',$x);
	}

}
