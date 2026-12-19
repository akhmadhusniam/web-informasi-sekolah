<?php
class Download extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->model('m_files');
		$this->load->helper('download');
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
	}
	function index(){
		$x['data']=$this->m_files->get_all_files();
		$this->load->view('depan/v_download',$x);
	}

	function get_file(){
		$id=$this->uri->segment(3);
		$get_db=$this->m_files->get_file_byid($id);
		$q=$get_db->row_array();
		if(empty($q)) show_404();
		$file=$q['file_data'];
		$path='./assets/files/'.$file;
		if(!is_file($path)) show_404();
		// nama berkas dari judulnya, bukan kode acak
		$name=(url_title($q['file_judul']) ?: 'berkas').'.'.pathinfo($file,PATHINFO_EXTENSION);
		force_download($name, file_get_contents($path));
	}

}
