<?php
class Agenda extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
		$this->load->model('m_agenda');
		$this->load->library('upload');
	}


	function index(){
		$x['data']=$this->m_agenda->get_all_agenda();
		$this->load->view('admin/v_agenda',$x);
	}

	function simpan_agenda(){
		$nama_agenda=strip_tags($this->input->post('xnama_agenda'));
		$deskripsi=$this->input->post('xdeskripsi');
		$mulai=$this->input->post('xmulai');
		$selesai=$this->input->post('xselesai') ?: NULL; // '' tersimpan 0000-00-00, agendanya lalu dianggap sudah lewat
		$tempat=$this->input->post('xtempat');
		$waktu=$this->input->post('xwaktu');
		$keterangan=$this->input->post('xketerangan');
		if($e=$this->tanggal_salah($mulai,$selesai)){
			$this->session->set_flashdata('gagal',$e);
			redirect('admin/agenda');
		}
		$this->m_agenda->simpan_agenda($nama_agenda,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan);
		echo $this->session->set_flashdata('msg','success');
		redirect('admin/agenda');
	}

	function update_agenda(){
		$kode=strip_tags($this->input->post('kode'));
		$nama_agenda=strip_tags($this->input->post('xnama_agenda'));
		$deskripsi=$this->input->post('xdeskripsi');
		$mulai=$this->input->post('xmulai');
		$selesai=$this->input->post('xselesai') ?: NULL; // '' tersimpan 0000-00-00, agendanya lalu dianggap sudah lewat
		$tempat=$this->input->post('xtempat');
		$waktu=$this->input->post('xwaktu');
		$keterangan=$this->input->post('xketerangan');
		if($e=$this->tanggal_salah($mulai,$selesai)){
			$this->session->set_flashdata('gagal',$e);
			redirect('admin/agenda');
		}
		$this->m_agenda->update_agenda($kode,$nama_agenda,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan);
		echo $this->session->set_flashdata('msg','info');
		redirect('admin/agenda');
	}
	// tanggal bisa diketik manual: tanpa ini teks sembarang tersimpan 0000-00-00 dan agendanya dianggap sudah lewat
	private function tanggal_salah($mulai,$selesai){
		if(!$mulai) return 'Tanggal mulai wajib diisi.';
		foreach(array_filter(array($mulai,$selesai)) as $t){
			$d=DateTime::createFromFormat('!Y-m-d',$t);
			if(!$d || $d->format('Y-m-d')!==$t) return 'Tanggal harus berformat tahun-bulan-tanggal, misalnya 2027-01-04.';
		}
		if($selesai && $selesai<$mulai) return 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
		return '';
	}

	function hapus_agenda(){
		$kode=strip_tags($this->input->post('kode'));
		$this->m_agenda->hapus_agenda($kode);
		echo $this->session->set_flashdata('msg','success-hapus');
		redirect('admin/agenda');
	}

}