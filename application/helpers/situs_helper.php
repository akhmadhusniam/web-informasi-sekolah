<?php
defined('BASEPATH') OR exit('No direct script access allowed');

const BULAN = array(1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
const HARI = array(1=>'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu');

// "2026-01-12" atau timestamp MySQL -> "12 Januari 2026"; kosong bila tanggalnya tidak ada
function tanggal_indo($tanggal){
	$t=strtotime((string)$tanggal);
	return $t>0 ? date('j',$t).' '.BULAN[(int)date('n',$t)].' '.date('Y',$t) : '';
}

// "12 Januari 2026", "12–14 Januari 2026", atau "30 Januari – 2 Februari 2026"
function rentang_indo($mulai,$selesai){
	$a=strtotime((string)$mulai); $b=strtotime((string)$selesai);
	if($a<=0 || $b<=$a) return tanggal_indo($mulai);
	if(date('Y-m',$a)===date('Y-m',$b)) return date('j',$a).'–'.tanggal_indo($selesai);
	$awal=tanggal_indo($mulai);
	if(date('Y',$a)===date('Y',$b)) $awal=substr($awal,0,-5);
	return $awal.' – '.tanggal_indo($selesai);
}

// jarak dari hari ini (Y-m-d) ke tanggal yang akan datang: "besok" atau "12 hari lagi"
function sisa_hari($tanggal,$kini){
	$n=(int)round((strtotime($tanggal)-strtotime($kini))/86400);
	return $n===1 ? 'besok' : $n.' hari lagi';
}

// potongan teks polos yang aman ditampilkan
function cuplikan($html,$jumlah){
	$kata=preg_split('/\s+/u',trim(html_entity_decode(strip_tags(str_replace('<',' <',(string)$html)),ENT_QUOTES,'UTF-8')));
	$potong=implode(' ',array_slice($kata,0,$jumlah));
	return html_escape(count($kata)>$jumlah ? $potong.' …' : $potong);
}

// isian textarea: aman, baris baru dipertahankan, alamat web jadi tautan
function paragraf($teks){
	$teks=nl2br(html_escape(trim(strip_tags((string)$teks))));
	// bukan auto_link(): fungsi itu memotong alamat yang berisi & (sudah menjadi &amp;)
	return preg_replace('~\bhttps?://(?:[^\s<&]|&amp;)+(?<![.,;:!?)])~','<a href="$0">$0</a>',$teks);
}

// baris tbl_files -> unduhan bernama sesuai judulnya; 404 bila baris atau berkasnya tidak ada
function kirim_berkas($q){
	$path=empty($q) ? '' : './assets/files/'.basename($q['file_data']);
	if(!is_file($path)) show_404();
	get_instance()->load->helper('download');
	force_download((url_title($q['file_judul']) ?: 'berkas').'.'.pathinfo($path,PATHINFO_EXTENSION), file_get_contents($path));
}

// berkas lama dicari di database, bukan dari isian formulir, supaya yang terhapus pasti milik baris itu sendiri
function hapus_berkas_lama($tabel,$kolom_id,$id,$kolom_berkas,$folder='images'){
	$nama=basename((string)get_instance()->db->select($kolom_berkas)->get_where($tabel,array($kolom_id=>$id))->row($kolom_berkas));
	if($nama!=='' && is_file('./assets/'.$folder.'/'.$nama)) unlink('./assets/'.$folder.'/'.$nama);
}

// alamat aset dengan versi = waktu ubah file, supaya browser pengunjung tidak memakai CSS/JS lama
function aset($path){
	return base_url($path).'?v='.@filemtime(FCPATH.$path);
}

function bagikan_wa($teks,$url){
	return 'https://wa.me/?text='.rawurlencode($teks."\n".$url);
}

// foto unggahan: ditegakkan, dikecilkan tanpa mengubah bentuk, dan data EXIF (termasuk lokasi GPS) dibuang
// shortcut: arah EXIF yang tercermin (2, 4, 5, 7) diabaikan, tambahkan imageflip() bila ada kamera yang memakainya
function rapikan_foto($path,$maks){
	$info=@getimagesize($path);
	if(!$info || !in_array($info[2],array(IMAGETYPE_JPEG,IMAGETYPE_PNG))) return FALSE;
	if(!function_exists('imagecreatetruecolor')){
		log_message('error','Foto disimpan apa adanya karena ekstensi PHP gd tidak aktif: '.basename($path));
		return FALSE;
	}
	@ini_set('memory_limit','512M'); // foto HP 50 MP butuh sekitar 200 MB saat dibuka
	$jpeg=$info[2]===IMAGETYPE_JPEG;
	$asal=$jpeg ? @imagecreatefromjpeg($path) : @imagecreatefrompng($path);
	if(!$asal) return FALSE;
	$skala=min(1,$maks/max($info[0],$info[1]));
	$l=max(1,(int)round($info[0]*$skala)); $t=max(1,(int)round($info[1]*$skala));
	$hasil=imagecreatetruecolor($l,$t);
	imagealphablending($hasil,FALSE);
	imagesavealpha($hasil,TRUE);
	imagecopyresampled($hasil,$asal,0,0,0,0,$l,$t,$info[0],$info[1]);
	$exif=$jpeg && function_exists('exif_read_data') ? @exif_read_data($path) : FALSE;
	$putar=array(3=>180,6=>270,8=>90);
	$arah=isset($exif['Orientation']) ? (int)$exif['Orientation'] : 1;
	if(isset($putar[$arah])) $hasil=imagerotate($hasil,$putar[$arah],0);
	return $jpeg ? imagejpeg($hasil,$path,82) : imagepng($hasil,$path);
}
