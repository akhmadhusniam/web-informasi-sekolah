<?php
// Pengaturan hosting untuk situs sekolah dan PPDB.
// Di server: salin file ini menjadi produksi.php lalu isi nilainya.
// Selama produksi.php ada, situs berjalan dalam mode production (pesan error tidak ditampilkan).
// Jangan buat produksi.php di komputer lokal.
return array(
	'base_url'   => 'https://www.domain-sekolah.sch.id/', // wajib diakhiri garis miring
	'db_sekolah' => array('hostname' => 'localhost', 'username' => '', 'password' => '', 'database' => ''),
	'db_ppdb'    => array('hostname' => 'localhost', 'username' => '', 'password' => '', 'database' => ''),
);
