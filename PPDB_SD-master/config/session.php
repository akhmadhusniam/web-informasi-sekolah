<?php
	// Dipakai semua halaman dan controller PPDB, harus dipanggil sebelum ada output.
	// SameSite=Strict: permintaan dari situs lain tidak membawa session (perlindungan CSRF, termasuk link hapus).
	session_set_cookie_params([
		'httponly' => true,
		'samesite' => 'Strict',
		'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
	]);
	session_start();

	// Escape data sebelum ditampilkan di HTML
	function e($teks) {
		return htmlspecialchars((string) $teks, ENT_QUOTES);
	}

	// Hentikan halaman jika belum login sebagai admin/pegawai (atau bukan $hak yang diminta)
	function wajib_login($hak = null) {
		if (!isset($_SESSION['idne'])) {
			header('Location: ../../view/login/index.php');
			exit;
		}
		if ($hak !== null && $_SESSION['hak'] !== $hak) {
			http_response_code(403);
			exit('Anda tidak memiliki akses ke halaman ini.');
		}
	}
