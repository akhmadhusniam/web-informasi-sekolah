<?php
class M_galeri extends CI_Model{

	function get_all_galeri(){
		$hsl=$this->db->query("SELECT tbl_galeri.*,DATE_FORMAT(galeri_tanggal,'%d/%m/%Y') AS tanggal,album_nama FROM tbl_galeri join tbl_album on galeri_album_id=album_id ORDER BY galeri_id DESC");
		return $hsl;
	}
	function simpan_galeri($judul,$album,$user_id,$user_nama,$gambar){
		return $this->db->query("insert into tbl_galeri(galeri_judul,galeri_album_id,galeri_pengguna_id,galeri_author,galeri_gambar) values (?,?,?,?,?)", array($judul,$album,$user_id,$user_nama,$gambar));
	}
	
	function update_galeri($galeri_id,$judul,$album,$user_id,$user_nama,$gambar){
		$hsl=$this->db->query("update tbl_galeri set galeri_judul=?,galeri_album_id=?,galeri_pengguna_id=?,galeri_author=?,galeri_gambar=? where galeri_id=?", array($judul,$album,$user_id,$user_nama,$gambar,$galeri_id));
		return $hsl;
	}
	function update_galeri_tanpa_img($galeri_id,$judul,$album,$user_id,$user_nama){
		$hsl=$this->db->query("update tbl_galeri set galeri_judul=?,galeri_album_id=?,galeri_pengguna_id=?,galeri_author=? where galeri_id=?", array($judul,$album,$user_id,$user_nama,$galeri_id));
		return $hsl;
	}
	function hapus_galeri($kode){
		return $this->db->query("delete from tbl_galeri where galeri_id=?", array($kode));
	}

	//Front-End
	function get_galeri_home(){
		$hsl=$this->db->query("SELECT tbl_galeri.*,DATE_FORMAT(galeri_tanggal,'%d/%m/%Y') AS tanggal,album_nama FROM tbl_galeri join tbl_album on galeri_album_id=album_id ORDER BY galeri_id DESC limit 4");
		return $hsl;
	}


}