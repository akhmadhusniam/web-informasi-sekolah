<?php
class Prestasi extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
		$this->load->model('m_prestasi');
	}

	function index(){
		$x['data']=$this->m_prestasi->get_all_prestasi();
		$this->load->view('admin/v_prestasi',$x);
	}

	private function isian(){
		$this->load->library('form_validation');
		$this->form_validation->set_rules('xlomba','Lomba','trim|required|max_length[100]');
		$this->form_validation->set_rules('xhasil','Hasil','trim|required|max_length[30]');
		$this->form_validation->set_rules('xajang','Ajang','trim|required|max_length[150]');
		if(!$this->form_validation->run()){
			$this->session->set_flashdata('gagal','Prestasi belum tersimpan. Lomba, hasil, dan ajang wajib diisi.');
			redirect('admin/prestasi');
		}
		return array($this->input->post('xlomba'),$this->input->post('xhasil'),$this->input->post('xajang'));
	}

	function simpan_prestasi(){
		list($lomba,$hasil,$ajang)=$this->isian();
		$this->m_prestasi->simpan_prestasi($lomba,$hasil,$ajang);
		$this->session->set_flashdata('msg','success');
		redirect('admin/prestasi');
	}

	function update_prestasi(){
		list($lomba,$hasil,$ajang)=$this->isian();
		$this->m_prestasi->update_prestasi($this->input->post('kode'),$lomba,$hasil,$ajang);
		$this->session->set_flashdata('msg','info');
		redirect('admin/prestasi');
	}

	function hapus_prestasi(){
		$this->m_prestasi->hapus_prestasi($this->input->post('kode'));
		$this->session->set_flashdata('msg','success-hapus');
		redirect('admin/prestasi');
	}
}
