<?php
class M_login extends CI_Model{
    // return baris pengguna jika username & password cocok dan akun aktif, NULL jika tidak
    function cekadmin($u,$p){
        $row=$this->db->query("SELECT * FROM tbl_pengguna WHERE pengguna_username=? AND pengguna_status=1", array($u))->row_array();
        if(empty($row)) return NULL;
        $hash=(string)$row['pengguna_password'];
        // hash lama (md5, 32 hex) tetap diterima, lalu langsung diganti ke password_hash
        $is_md5=(bool)preg_match('/^[a-f0-9]{32}$/i',$hash);
        $valid=$is_md5 ? hash_equals(strtolower($hash), md5($p)) : password_verify($p,$hash);
        if(!$valid) return NULL;
        if($is_md5 || password_needs_rehash($hash, PASSWORD_DEFAULT)){
            $this->db->query("UPDATE tbl_pengguna SET pengguna_password=? WHERE pengguna_id=?", array(password_hash($p, PASSWORD_DEFAULT),$row['pengguna_id']));
        }
        return $row;
    }

    // TRUE jika sudah 5 kali gagal dalam 15 menit untuk username + IP ini.
    // Percobaan dicatat sebelum password dicek, supaya batasnya tidak lolos lewat request bersamaan.
    function terkunci($u,$ip){
        $this->db->query("DELETE FROM tbl_login_gagal WHERE gagal_waktu < NOW() - INTERVAL 15 MINUTE");
        if(!$this->db->query("INSERT INTO tbl_login_gagal (gagal_username,gagal_ip,gagal_waktu) VALUES (?,?,NOW())", array($u,$ip))) return TRUE;
        $id=$this->db->insert_id();
        $n=$this->db->query("SELECT COUNT(*) AS n FROM tbl_login_gagal WHERE gagal_username=? AND gagal_ip=?", array($u,$ip))->row()->n;
        if($n<=5) return FALSE;
        $this->db->query("DELETE FROM tbl_login_gagal WHERE gagal_id=?", array($id)); // mencoba saat terkunci tidak memperpanjang kunci
        return TRUE;
    }

    function hapus_gagal($u,$ip){
        $this->db->query("DELETE FROM tbl_login_gagal WHERE gagal_username=? AND gagal_ip=?", array($u,$ip));
    }

}
