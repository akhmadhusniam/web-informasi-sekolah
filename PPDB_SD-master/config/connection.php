<?php
	date_default_timezone_set('Asia/Jakarta'); // waktu daftar ditulis dalam WIB
	// Di hosting, isi application/config/produksi.php (lihat produksi.contoh.php)
	$produksi = __DIR__ . '/../../application/config/produksi.php';
	if (is_file($produksi)) {
		ini_set('display_errors', 0);
		$produksi = require $produksi;
		$koneksi = $produksi['db_ppdb'];
	} else {
		$koneksi = array('hostname' => 'localhost', 'username' => 'root', 'password' => '', 'database' => 'ppdb_online');
	}

	// Query gagal mengembalikan false (bukan exception, default PHP 8.1+) supaya pesan "Data gagal ..." tampil
	mysqli_report(MYSQLI_REPORT_OFF);
	$conn = mysqli_connect($koneksi['hostname'], $koneksi['username'], $koneksi['password'], $koneksi['database']);

	if (!$conn) {
		die("Koneksi database gagal.");
	}
