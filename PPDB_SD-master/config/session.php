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

	// TRUE bila $kunci ("admin:<username>" / "peserta:<nisn>") sudah 5 kali gagal dalam 15 menit dari IP ini.
	// Percobaan dicatat sebelum dicek, supaya batasnya tidak lolos lewat permintaan bersamaan.
	// Tanggal lahir anak SD hanya beberapa ribu kemungkinan, jadi tanpa batas ini login peserta mudah ditebak.
	function terkunci($conn, $kunci) {
		$ip = $_SERVER['REMOTE_ADDR'] ?? '';
		mysqli_query($conn, "DELETE FROM login_gagal WHERE waktu < NOW() - INTERVAL 15 MINUTE");
		$st = mysqli_prepare($conn, "INSERT INTO login_gagal (kunci, ip, waktu) VALUES (?, ?, NOW())");
		if (!$st || !mysqli_stmt_bind_param($st, 'ss', $kunci, $ip) || !mysqli_stmt_execute($st)) return true; // tabel belum ada: tolak, jangan buka tanpa batas
		$id = mysqli_insert_id($conn);
		$st = mysqli_prepare($conn, "SELECT COUNT(*) FROM login_gagal WHERE kunci = ? AND ip = ?");
		mysqli_stmt_bind_param($st, 'ss', $kunci, $ip);
		mysqli_stmt_execute($st);
		mysqli_stmt_bind_result($st, $n);
		mysqli_stmt_fetch($st);
		mysqli_stmt_close($st);
		if ($n <= 5) return false;
		mysqli_query($conn, "DELETE FROM login_gagal WHERE id = " . (int) $id); // mencoba saat terkunci tidak memperpanjang kunci
		return true;
	}

	function hapus_gagal($conn, $kunci) {
		$ip = $_SERVER['REMOTE_ADDR'] ?? '';
		$st = mysqli_prepare($conn, "DELETE FROM login_gagal WHERE kunci = ? AND ip = ?");
		mysqli_stmt_bind_param($st, 'ss', $kunci, $ip);
		mysqli_stmt_execute($st);
	}

	function pesan_terkunci() {
		return '<div class="alert alert-danger" id="alert">Terlalu banyak percobaan masuk. Coba lagi dalam 15 menit.</div>';
	}
