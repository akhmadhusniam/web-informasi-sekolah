<?php
class Galeri extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->model('m_galeri');
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
	}
	function index(){
		$x['all_galeri']=$this->m_galeri->get_all_galeri();
		$this->load->view('depan/v_galeri',$x);
	}
}
