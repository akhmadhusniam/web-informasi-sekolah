<?php
class Dashboard extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
		$this->load->model('m_pengunjung');
	}
	function index(){
		$x['visitor'] = $this->m_pengunjung->statistik_pengujung() ?: array();
		$x['pesan'] = $this->db->order_by('inbox_id','DESC')->get_where('tbl_inbox', array('inbox_status'=>'1'), 5);
		$x['terakhir'] = $this->db->query("SELECT
			(SELECT MAX(pengumuman_tanggal) FROM tbl_pengumuman) AS pengumuman,
			(SELECT MIN(agenda_mulai) FROM tbl_agenda WHERE agenda_mulai>=CURDATE()) AS agenda,
			(SELECT MAX(tulisan_tanggal) FROM tbl_tulisan) AS berita,
			(SELECT MAX(galeri_tanggal) FROM tbl_galeri) AS foto,
			(SELECT MAX(file_tanggal) FROM tbl_files) AS berkas")->row();
		$this->load->view('admin/v_dashboard',$x);
	}
	
}