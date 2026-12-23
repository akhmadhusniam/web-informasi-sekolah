<?php
class M_prestasi extends CI_Model{

	function get_all_prestasi(){
		return $this->db->query("SELECT * FROM tbl_prestasi ORDER BY prestasi_id DESC");
	}
	function get_prestasi_home(){
		return $this->db->query("SELECT * FROM tbl_prestasi ORDER BY prestasi_id DESC LIMIT 6");
	}
	function simpan_prestasi($lomba,$hasil,$ajang){
		return $this->db->query("INSERT INTO tbl_prestasi(prestasi_lomba,prestasi_hasil,prestasi_ajang) VALUES (?,?,?)", array($lomba,$hasil,$ajang));
	}
	function update_prestasi($kode,$lomba,$hasil,$ajang){
		return $this->db->query("UPDATE tbl_prestasi SET prestasi_lomba=?,prestasi_hasil=?,prestasi_ajang=? WHERE prestasi_id=?", array($lomba,$hasil,$ajang,$kode));
	}
	function hapus_prestasi($kode){
		return $this->db->query("DELETE FROM tbl_prestasi WHERE prestasi_id=?", array($kode));
	}
}
