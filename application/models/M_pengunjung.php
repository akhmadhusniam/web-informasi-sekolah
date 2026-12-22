<?php
class M_pengunjung extends CI_Model{

	function statistik_pengujung(){
        $query = $this->db->query("SELECT DATE_FORMAT(pengunjung_tanggal,'%d') AS tgl,COUNT(pengunjung_ip) AS jumlah FROM tbl_pengunjung WHERE pengunjung_tanggal>=DATE_FORMAT(CURDATE(),'%Y-%m-01') GROUP BY tgl ORDER BY tgl");

        if($query->num_rows() > 0){
            foreach($query->result() as $data){
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function count_visitor(){
        if ($this->agent->is_robot()) return; // bot mesin pencari bukan pengunjung
        $user_ip=$_SERVER['REMOTE_ADDR'];
        if ($this->agent->is_browser()){
            $agent = $this->agent->browser();
        }elseif ($this->agent->is_mobile()){
            $agent = $this->agent->mobile();
        }else{
            $agent='Other';
        }
        $cek_ip=$this->db->query("SELECT 1 FROM tbl_pengunjung WHERE pengunjung_ip=? AND pengunjung_tanggal>=CURDATE() LIMIT 1", array($user_ip)); // tanpa DATE() supaya indeks ip+tanggal terpakai
        if($cek_ip->num_rows() <= 0){
            $hsl=$this->db->query("INSERT INTO tbl_pengunjung (pengunjung_ip,pengunjung_perangkat) VALUES(?,?)", array($user_ip,$agent));
            return $hsl;
        }
    }

}
