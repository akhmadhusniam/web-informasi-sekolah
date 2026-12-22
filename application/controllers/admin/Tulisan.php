<?php
class Tulisan extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
		$this->load->model('m_kategori');
		$this->load->model('m_tulisan');
		$this->load->model('m_pengguna');
		$this->load->library('upload');
	}


	function index(){
		$x['data']=$this->m_tulisan->get_all_tulisan();
		$this->load->view('admin/v_tulisan',$x);
	}
	function add_tulisan(){
		$x['kat']=$this->m_kategori->get_all_kategori();
		$this->load->view('admin/v_add_tulisan',$x);
	}
	function get_edit(){
		$kode=$this->uri->segment(4);
		$x['data']=$this->m_tulisan->get_tulisan_by_kode($kode);
		if($x['data']->num_rows()==0) show_404();
		$x['kat']=$this->m_kategori->get_all_kategori();
		$this->load->view('admin/v_edit_tulisan',$x);
	}
	// dicek sebelum unggah, supaya berita tidak tersimpan tanpa kategori dan gambarnya tidak tertinggal
	private function kategori_nama($id){
		$nama=$this->m_kategori->get_kategori_byid($id)->row('kategori_nama');
		if($nama===NULL){
			$this->session->set_flashdata('gagal','Kategori tidak ditemukan. Pilih kategori lain.');
			redirect('admin/tulisan');
		}
		return $nama;
	}

	function simpan_tulisan(){
		$kategori_nama=$this->kategori_nama($this->input->post('xkategori'));
				$config['upload_path'] = './assets/images/'; //path folder
	            $config['allowed_types'] = 'gif|jpg|png|jpeg'; //type yang dapat diakses bisa anda sesuaikan
	            $config['encrypt_name'] = TRUE; //nama yang terupload nantinya

	            $this->upload->initialize($config);
	            if(!empty($_FILES['filefoto']['name']))
	            {
	                if ($this->upload->do_upload('filefoto'))
	                {
	                        $gbr = $this->upload->data();
	                        rapikan_foto($gbr['full_path'],1200);

	                        $gambar=$gbr['file_name'];
													$judul=strip_tags($this->input->post('xjudul'));
													$isi=$this->input->post('xisi');
													$slug=$this->slug_baru($judul);
													$kategori_id=strip_tags($this->input->post('xkategori'));
													//$imgslider=$this->input->post('ximgslider');
													$imgslider='0';
													$kode=$this->session->userdata('idadmin');
													$user=$this->m_pengguna->get_pengguna_login($kode);
													$p=$user->row_array();
													$user_id=$p['pengguna_id'];
													$user_nama=$p['pengguna_nama'];
													$this->m_tulisan->simpan_tulisan($judul,$isi,$kategori_id,$kategori_nama,$imgslider,$user_id,$user_nama,$gambar,$slug);
													echo $this->session->set_flashdata('msg','success');
													redirect('admin/tulisan');
											}else{
	                    echo $this->session->set_flashdata('msg','warning');
	                    redirect('admin/tulisan');
	                }

	            }else{
					redirect('admin/tulisan');
				}

	}

	// alamat berita dari judulnya: huruf kecil, angka, tanda hubung, dan tidak kembar
	private function slug_baru($judul){
		$dasar=trim(preg_replace('/[^a-z0-9]+/','-',strtolower($judul)),'-') ?: 'berita';
		$slug=$dasar;
		for($n=2; $this->db->where('tulisan_slug',$slug)->count_all_results('tbl_tulisan'); $n++) $slug=$dasar.'-'.$n;
		return $slug;
	}

	// alamat tidak ikut berubah saat judul diubah, supaya tautan yang sudah dibagikan tetap jalan
	function update_tulisan(){
		if($this->m_tulisan->get_tulisan_by_kode($this->input->post('kode'))->num_rows()==0) show_404();
		$kategori_nama=$this->kategori_nama($this->input->post('xkategori'));

	            $config['upload_path'] = './assets/images/'; //path folder
	            $config['allowed_types'] = 'gif|jpg|png|jpeg'; //type yang dapat diakses bisa anda sesuaikan
	            $config['encrypt_name'] = TRUE; //nama yang terupload nantinya

	            $this->upload->initialize($config);
	            if(!empty($_FILES['filefoto']['name']))
	            {
	                if ($this->upload->do_upload('filefoto'))
	                {
	                        $gbr = $this->upload->data();
	                        rapikan_foto($gbr['full_path'],1200);

	                        $gambar=$gbr['file_name'];
	                        $tulisan_id=$this->input->post('kode');
	                        $judul=strip_tags($this->input->post('xjudul'));
													$isi=$this->input->post('xisi');
													$kategori_id=strip_tags($this->input->post('xkategori'));
													//$imgslider=$this->input->post('ximgslider');
													$imgslider='0';
													$kode=$this->session->userdata('idadmin');
													$user=$this->m_pengguna->get_pengguna_login($kode);
													$p=$user->row_array();
													$user_id=$p['pengguna_id'];
													$user_nama=$p['pengguna_nama'];
													$lama=$this->m_tulisan->get_tulisan_by_kode($tulisan_id)->row_array();
													$this->m_tulisan->update_tulisan($tulisan_id,$judul,$isi,$kategori_id,$kategori_nama,$imgslider,$user_id,$user_nama,$gambar);
													$path='./assets/images/'.basename((string)($lama['tulisan_gambar'] ?? ''));
													if(is_file($path)) unlink($path);
													echo $this->session->set_flashdata('msg','info');
													redirect('admin/tulisan');

	                }else{
	                    echo $this->session->set_flashdata('msg','warning');
	                    redirect('admin/tulisan');
	                }

	            }else{
									$tulisan_id=$this->input->post('kode');
									$judul=strip_tags($this->input->post('xjudul'));
									$isi=$this->input->post('xisi');
									$kategori_id=strip_tags($this->input->post('xkategori'));
									//$imgslider=$this->input->post('ximgslider');
									$imgslider='0';
									$kode=$this->session->userdata('idadmin');
									$user=$this->m_pengguna->get_pengguna_login($kode);
									$p=$user->row_array();
									$user_id=$p['pengguna_id'];
									$user_nama=$p['pengguna_nama'];
									$this->m_tulisan->update_tulisan_tanpa_img($tulisan_id,$judul,$isi,$kategori_id,$kategori_nama,$imgslider,$user_id,$user_nama);
									echo $this->session->set_flashdata('msg','info');
									redirect('admin/tulisan');
	            }

	}

	function hapus_tulisan(){
		$kode=$this->input->post('kode');
		$gambar=$this->input->post('gambar');
		$path='./assets/images/'.basename((string)$gambar);
		if(is_file($path)) unlink($path);
		$this->m_tulisan->hapus_tulisan($kode);
		echo $this->session->set_flashdata('msg','success-hapus');
		redirect('admin/tulisan');
	}

}
