<?php
class Blog extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->model('m_tulisan');
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
	}
	function index(){
		$jum=$this->m_tulisan->berita();
        $page=$this->uri->segment(3);
        if(!$page):
            $offset = 0;
        else:
            $offset = $page;
        endif;
        $limit=5;
        $config['base_url'] = base_url() . 'blog/index/';
            $config['total_rows'] = $jum->num_rows();
            $config['per_page'] = $limit;
            $config['uri_segment'] = 3;
            $this->pagination->initialize($config);
            $x['page'] =$this->pagination->create_links();
						$x['data']=$this->m_tulisan->berita_perpage($offset,$limit);
						$x['category']=$this->kategori_terisi();
						$x['populer']=$this->db->query("SELECT * FROM tbl_tulisan ORDER BY tulisan_views DESC LIMIT 5");
						$this->load->view('depan/v_blog',$x);
	}
	function detail($slugs=''){
		$slug=htmlspecialchars($slugs,ENT_QUOTES);
		$query = $this->db->get_where('tbl_tulisan', array('tulisan_slug' => $slug));
		if($query->num_rows() > 0){
			$b=$query->row_array();
			$kode=$b['tulisan_id'];
			$this->db->query("UPDATE tbl_tulisan SET tulisan_views=tulisan_views+1 WHERE tulisan_id=?", array($kode));
			$data=$this->m_tulisan->get_berita_by_kode($kode);
			$row=$data->row_array();
			$x['id']=$row['tulisan_id'];
			$x['title']=$row['tulisan_judul'];
			$x['image']=$row['tulisan_gambar'];
			$x['blog'] =$row['tulisan_isi'];
			$x['tanggal']=$row['tulisan_tanggal'];
			$x['author']=$row['tulisan_author'];
			$x['kategori']=$row['tulisan_kategori_nama'];
			$x['slug']=$row['tulisan_slug'];
			$x['category']=$this->kategori_terisi();
			$x['populer']=$this->db->query("SELECT * FROM tbl_tulisan ORDER BY tulisan_views DESC LIMIT 5");
			$this->load->view('depan/v_blog_detail',$x);
		}else{
			show_404();
		}
	}

	function kategori(){
		 $slug=(string) $this->uri->segment(3);
		 $kategori=str_replace("-"," ",$slug);
		 // cocok persis dengan tautan dari v_blog (spasi jadi -); LIKE dulu ikut menangkap kategori lain
		 $query = $this->db->query("SELECT tbl_tulisan.*,DATE_FORMAT(tulisan_tanggal,'%d/%m/%Y') AS tanggal FROM tbl_tulisan WHERE REPLACE(tulisan_kategori_nama,' ','-') = ? ORDER BY tulisan_id DESC LIMIT 50", array($slug));
		 if($query->num_rows() > 0){
			 $x['data']=$query;
			 $x['category']=$this->kategori_terisi();
 			 $x['populer']=$this->db->query("SELECT * FROM tbl_tulisan ORDER BY tulisan_views DESC LIMIT 5");
			 $this->load->view('depan/v_blog',$x);
		 }else{
			 echo $this->session->set_flashdata('msg','<div class="alert alert-danger">Tidak Ada artikel untuk kategori <b>'.html_escape($kategori).'</b></div>');
			 redirect('artikel');
		 }
	}

    function search(){
        // kueri sudah berparameter: kata kunci dicari apa adanya (judul disimpan tanpa escape), escape hanya saat ditampilkan
        $keyword=mb_substr(trim((string) $this->input->get('keyword')),0,100);
        $query=$this->m_tulisan->cari_berita($keyword);
				if($query->num_rows() > 0){
					$x['data']=$query;
					$x['category']=$this->kategori_terisi();
  				$x['populer']=$this->db->query("SELECT * FROM tbl_tulisan ORDER BY tulisan_views DESC LIMIT 5");
          $this->load->view('depan/v_blog',$x);
	 		 }else{
				 echo $this->session->set_flashdata('msg','<div class="alert alert-danger">Tidak dapat menemukan artikel dengan kata kunci <b>'.html_escape($keyword).'</b></div>');
				 redirect('artikel');
			 }
    }

	// hanya kategori yang punya berita, supaya tidak ada tautan yang berujung kosong
	private function kategori_terisi(){
		return $this->db->query("SELECT DISTINCT tulisan_kategori_nama AS kategori_nama FROM tbl_tulisan ORDER BY tulisan_kategori_nama");
	}
}
