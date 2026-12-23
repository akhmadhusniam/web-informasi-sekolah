<?php
class Pengumuman extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->model('m_pengumuman');
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
	}
	function index(){
		$jum=$this->m_pengumuman->pengumuman();
        $page=$this->uri->segment(3);
        if(!$page):
            $offset = 0;
        else:
            $offset = $page;
        endif;
        $limit=7;
        $config['base_url'] = base_url() . 'pengumuman/index/';
            $config['total_rows'] = $jum->num_rows();
            $config['per_page'] = $limit;
            $config['uri_segment'] = 3;
            $this->pagination->initialize($config);
            $x['page'] =$this->pagination->create_links();
						$x['data']=$this->m_pengumuman->pengumuman_perpage($offset,$limit);
						$this->load->view('depan/v_pengumuman',$x);
	}

	// alamat tetap untuk dibagikan; halaman daftar bergeser setiap ada pengumuman baru
	function baca($id=''){
		$x['row']=ctype_digit($id) ? $this->m_pengumuman->get_pengumuman_byid($id)->row() : NULL;
		if(!$x['row']) show_404();
		$this->load->view('depan/v_pengumuman_detail',$x);
	}

}
