<?php
defined('BASEPATH') OR exit('No direct script access allowed');

const BULAN = array(1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');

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

function bagikan_wa($teks,$url){
	return 'https://wa.me/?text='.rawurlencode($teks."\n".$url);
}
