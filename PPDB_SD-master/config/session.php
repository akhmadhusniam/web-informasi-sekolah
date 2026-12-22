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

	// Isian formulir bisa dilewati (atau diubah di browser), jadi panjang dan angka dicek lagi di server
	function nomor_salah() {
		foreach (['nisn' => ['NISN', 10], 'no_kk' => ['No. KK', 16], 'nik' => ['NIK', 16]] as $k => [$label, $n]) {
			if (!preg_match('/^[0-9]{' . $n . '}$/', $_POST[$k] ?? '')) {
				return '<div class="alert alert-danger" id="alert">' . $label . ' harus ' . $n . ' angka.</div>';
			}
		}
		return '';
	}

	// Pesan bila INSERT/UPDATE identitas_siswa gagal karena NISN atau NIK sudah dipakai (kunci UNIQUE, errno 1062)
	function pesan_ganda() {
		return '<div class="alert alert-danger" id="alert">NISN atau NIK ini sudah terdaftar. Periksa lagi nomornya; jika anak ini sudah pernah didaftarkan, masuk lewat Login peserta dengan kode pendaftaran.</div>';
	}

	function pesan_terkunci() {
		return '<div class="alert alert-danger" id="alert">Terlalu banyak percobaan masuk. Coba lagi dalam 15 menit.</div>';
	}

	// Kode masuk peserta: 8 karakter acak tanpa yang mudah tertukar (0/O, 1/I/L), ditulis ABCD-EFGH.
	// 31^8 kemungkinan; bersama batas 5 percobaan/15 menit tidak bisa ditebak seperti tanggal lahir.
	function buat_kode() {
		$huruf = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
		$k = '';
		for ($i = 0; $i < 8; $i++) $k .= $huruf[random_int(0, strlen($huruf) - 1)];
		return substr($k, 0, 4) . '-' . substr($k, 4);
	}

	// "abcd efgh" atau "ABCD-EFGH" -> "ABCDEFGH"; hanya hash-nya yang disimpan
	function rapikan_kode($kode) {
		return preg_replace('/[^A-Z0-9]/', '', strtoupper((string) $kode));
	}

	function hash_kode($kode) {
		return password_hash(rapikan_kode($kode), PASSWORD_DEFAULT);
	}

	function kotak_kode($kode, $nama) {
		return '<div class="alert alert-warning" id="kode-daftar" role="alert" style="font-size:1rem">'
			. 'Kode pendaftaran ' . e($nama) . ': <strong style="font-size:1.6rem;letter-spacing:.12em;white-space:nowrap">' . e($kode) . '</strong><br>'
			. 'Catat atau foto kode ini sekarang. Kode ini dipakai bersama NISN untuk masuk kembali dan tidak bisa ditampilkan lagi. '
			. 'Jika hilang, minta kode baru ke sekolah.</div>';
	}
