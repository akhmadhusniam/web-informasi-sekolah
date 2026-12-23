<?php
// robots.txt dan sitemap.xml dibuat dari base_url, karena alamat situs baru pasti saat hosting
class Peta extends CI_Controller{
	function robots(){
		$dasar=rtrim((string)parse_url(base_url(),PHP_URL_PATH),'/');
		$baris=array('User-agent: *');
		foreach(array('/administrator','/admin/','/blog/search','/PPDB_SD-master/') as $p) $baris[]='Disallow: '.$dasar.$p;
		$baris[]='Allow: '.$dasar.'/PPDB_SD-master/view/halaman/index.php';
		$baris[]='Sitemap: '.site_url('sitemap.xml');
		$this->output->set_content_type('text/plain','utf-8')->set_output(implode("\n",$baris)."\n");
	}

	function sitemap(){
		$alamat=array();
		foreach(array('','artikel','pengumuman','agenda','guru','galeri','download','contact','about','visi_misi','spmb') as $p) $alamat[site_url($p)]=NULL;
		$alamat[base_url('PPDB_SD-master/view/halaman/index.php')]=NULL;
		foreach($this->db->query("SELECT tulisan_slug, tulisan_tanggal FROM tbl_tulisan ORDER BY tulisan_id DESC")->result() as $r){
			$alamat[site_url('artikel/'.$r->tulisan_slug)]=substr($r->tulisan_tanggal,0,10);
		}
		foreach($this->db->query("SELECT pengumuman_id, pengumuman_tanggal FROM tbl_pengumuman ORDER BY pengumuman_id DESC")->result() as $r){
			$alamat[site_url('pengumuman/baca/'.$r->pengumuman_id)]=substr($r->pengumuman_tanggal,0,10);
		}
		$xml='<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
		foreach($alamat as $loc=>$ubah){
			$xml.='<url><loc>'.htmlspecialchars($loc,ENT_XML1).'</loc>'.($ubah ? '<lastmod>'.$ubah.'</lastmod>' : '')."</url>\n";
		}
		$this->output->set_content_type('application/xml','utf-8')->set_output($xml.'</urlset>'."\n");
	}
}
