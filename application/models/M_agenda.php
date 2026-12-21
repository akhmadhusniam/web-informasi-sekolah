<?php
class M_agenda extends CI_Model{

	function get_all_agenda(){
		$hsl=$this->db->query("SELECT tbl_agenda.*,DATE_FORMAT(agenda_tanggal,'%d/%m/%Y') AS tanggal FROM tbl_agenda ORDER BY agenda_id DESC");
		return $hsl;
	}
	function simpan_agenda($nama_agenda,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan){
		$author=$this->session->userdata('nama');
		$hsl=$this->db->query("INSERT INTO tbl_agenda(agenda_nama,agenda_deskripsi,agenda_mulai,agenda_selesai,agenda_tempat,agenda_waktu,agenda_keterangan,agenda_author) VALUES (?,?,?,?,?,?,?,?)", array($nama_agenda,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan,$author));
		return $hsl;
	}
	function update_agenda($kode,$nama_agenda,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan){
		$author=$this->session->userdata('nama');
		$hsl=$this->db->query("UPDATE tbl_agenda SET agenda_nama=?,agenda_deskripsi=?,agenda_mulai=?,agenda_selesai=?,agenda_tempat=?,agenda_waktu=?,agenda_keterangan=?,agenda_author=? where agenda_id=?", array($nama_agenda,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan,$author,$kode));
		return $hsl;
	}
	function hapus_agenda($kode){
		$hsl=$this->db->query("DELETE FROM tbl_agenda WHERE agenda_id=?", array($kode));
		return $hsl;
	}

	//front-end
	function get_agenda_home(){
		$hsl=$this->db->query("SELECT tbl_agenda.*,DATE_FORMAT(agenda_tanggal,'%d/%m/%Y') AS tanggal FROM tbl_agenda WHERE COALESCE(agenda_selesai,agenda_mulai)>=CURDATE() ORDER BY agenda_mulai limit 3");
		return $hsl;
	}
	function agenda(){
		$hsl=$this->db->query("SELECT tbl_agenda.*,DATE_FORMAT(agenda_tanggal,'%d/%m/%Y') AS tanggal FROM tbl_agenda ORDER BY agenda_id DESC");
		return $hsl;
	}
	function agenda_perpage($offset,$limit){
		$hsl=$this->db->query("SELECT tbl_agenda.*,COALESCE(agenda_selesai,agenda_mulai)<CURDATE() AS lewat FROM tbl_agenda ORDER BY lewat, IF(lewat,-TO_DAYS(agenda_mulai),TO_DAYS(agenda_mulai)), agenda_id limit ?,?", array(max(0,(int)$offset),(int)$limit));
		return $hsl;
	}


} 