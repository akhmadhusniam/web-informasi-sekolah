<?php
// Isi contoh untuk Berita, Pengumuman, dan Agenda, supaya tampilan situs bisa dinilai sebelum ada isi asli.
// Ceritanya rekaan; yang nyata hanya foto piala FLS2N dan gerbang sekolah. Hapus sebelum situs online.
//   php tools/isi_contoh.php        pasang (isi contoh lama diganti)
//   php tools/isi_contoh.php hapus  buang semua isi contoh dan sampulnya
if (PHP_SAPI !== 'cli') exit;

define('BASEPATH', __DIR__);
define('ENVIRONMENT', 'development');
define('APPPATH', dirname(__DIR__) . '/application/');
$akar = dirname(__DIR__);
require $akar . '/application/config/database.php';
$c = $db['default'];
$conn = new mysqli($c['hostname'], $c['username'], $c['password'], $c['database']);
$conn->set_charset('utf8mb4');

// Penanda isi contoh: pengumuman dan agenda lewat kolom author (tidak tampil di situs);
// berita lewat nama gambar contoh-*.jpg, karena penulis berita tampil ("Oleh ...") dan unggahan panel bernama md5.
const TANDA = 'Contoh isi';
$gambar = $akar . '/assets/images/';

$conn->query("DELETE FROM tbl_tulisan WHERE tulisan_gambar LIKE 'contoh-%'");
$conn->query("DELETE FROM tbl_pengumuman WHERE pengumuman_author = '" . TANDA . "'");
$conn->query("DELETE FROM tbl_agenda WHERE agenda_author = '" . TANDA . "'");
foreach (glob($gambar . 'contoh-*.jpg') as $f) unlink($f);
if (($argv[1] ?? '') === 'hapus') exit("Isi contoh dihapus.\n");

function sampul($berkas, $label, $frasa) {
	$w = 1600; $h = 900;
	$im = imagecreatetruecolor($w, $h);
	$warna = function ($hex) use ($im) { return imagecolorallocate($im, hexdec(substr($hex, 1, 2)), hexdec(substr($hex, 3, 2)), hexdec(substr($hex, 5, 2))); };
	// latar, bukit belakang, bukit depan; dipilih dari frasanya supaya tetap sama setiap kali dibuat
	$paduan = array(array('#d9f0fb', '#c3e8cc', '#9fd8ae'), array('#fff0bf', '#ffdc73', '#ffc928'), array('#ffe2d9', '#ffc6b5', '#f7a78f'), array('#dff4e6', '#b4e0c1', '#7cc08d'));
	list($latar, $belakang, $depan) = $paduan[strlen($frasa) % 4];
	imagefill($im, 0, 0, $warna($latar));
	imagefilledellipse($im, 420, 1010, 1700, 620, $warna($belakang));
	imagefilledellipse($im, 1350, 1040, 1500, 640, $warna($depan));
	$tebal = 'C:/Windows/Fonts/segoeuib.ttf';
	imagettftext($im, 30, 0, 250, 230, $warna('#075535'), $tebal, $label);
	for ($ukuran = 120; $ukuran > 40; $ukuran -= 4) { // kecilkan sampai muat di potongan 4:3 (x 200-1400)
		$k = imagettfbbox($ukuran, 0, $tebal, $frasa);
		if ($k[2] <= 1400 - 250 - 30) break;
	}
	imagettftext($im, $ukuran, 0, 245, 430, $warna('#12291f'), $tebal, $frasa);
	imagejpeg($im, $berkas, 88);
}

function slug($judul) { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($judul)), '-'); }

// [tanggal, kategori_id, kategori, judul, sampul: foto asli (*.jpg) atau frasa tulisan tangan untuk ilustrasi, isi]
$berita = array(
	array('2026-05-20 10:00:00', 6, 'Prestasi', 'Tiga Piala FLS2N Tingkat Kecamatan untuk SD Negeri 1 Sumampir', 'theme/images/prestasi.jpg', '
<p>Siswa SD Negeri 1 Sumampir membawa pulang tiga piala dari Festival Lomba Seni Siswa Nasional (FLS2N) yang diselenggarakan Korwilcam Dinas Pendidikan Kecamatan Purwokerto Utara.</p>
<ul>
<li>Juara II cabang Seni Tari</li>
<li>Juara II cabang Kriya Anyam</li>
<li>Juara III cabang Gambar Bercerita</li>
</ul>
<p>Persiapan dilakukan selama beberapa pekan di sela jam pelajaran dan kegiatan ekstrakurikuler. Untuk kriya anyam, siswa berlatih menganyam dari bahan yang mudah didapat di sekitar rumah. Peserta gambar bercerita belajar menyusun cerita dalam beberapa panel sebelum mulai menggambar.</p>
<p>Kepala sekolah menyampaikan terima kasih kepada para guru pendamping dan orang tua yang mendukung latihan anak-anak. Piala kini dipajang di ruang guru dan bisa dilihat saat orang tua berkunjung ke sekolah.</p>'),
	array('2026-07-13 09:00:00', 1, 'Pendidikan', 'Hari Pertama Sekolah dan MPLS Tahun Ajaran 2026/2027', 'Halo, kelas 1!', '
<p>Senin, 13 Juli 2026, menjadi hari pertama tahun ajaran 2026/2027. Siswa baru kelas 1 datang ditemani orang tua dan disambut guru di depan gerbang sekolah.</p>
<p>Selama tiga hari pertama, siswa kelas 1 mengikuti Masa Pengenalan Lingkungan Sekolah (MPLS). Kegiatannya ringan dan menyenangkan:</p>
<ul>
<li>berkenalan dengan wali kelas dan teman sekelas,</li>
<li>berkeliling mengenal ruang kelas, perpustakaan, UKS, mushola, dan toilet,</li>
<li>belajar tata tertib sederhana, seperti antre, mencuci tangan, dan membuang sampah pada tempatnya,</li>
<li>bernyanyi dan bermain bersama kakak kelas.</li>
</ul>
<p>Orang tua diminta menjemput tepat waktu selama masa pengenalan, karena jam pulang kelas 1 lebih awal daripada kelas lain.</p>'),
	array('2026-08-17 10:30:00', 1, 'Pendidikan', 'Upacara Peringatan HUT ke-81 Republik Indonesia', 'Dirgahayu ke-81', '
<p>Seluruh warga SD Negeri 1 Sumampir mengikuti upacara peringatan Hari Ulang Tahun ke-81 Republik Indonesia di halaman sekolah pada Senin, 17 Agustus 2026.</p>
<p>Petugas upacara berasal dari siswa kelas 5 dan 6, yang sudah berlatih sejak awal Agustus. Pembacaan teks Proklamasi, Pancasila, dan Pembukaan UUD 1945 berjalan khidmat, diikuti lagu-lagu wajib yang dinyanyikan paduan suara siswa.</p>
<p>Dalam amanatnya, pembina upacara mengajak siswa mengisi kemerdekaan dengan hal sederhana: rajin belajar, menghormati guru dan orang tua, serta saling membantu teman.</p>'),
	array('2026-08-15 12:00:00', 13, 'Olah Raga', 'Lomba Tujuh Belasan: Balap Karung sampai Estafet Kelereng', 'Siap... mulai!', '
<p>Menyambut Hari Kemerdekaan, sekolah mengadakan lomba tujuh belasan pada Sabtu, 15 Agustus 2026. Setiap kelas mengirim wakil untuk tiap lomba, dan siswa lain menjadi suporter di pinggir lapangan.</p>
<p>Lomba disesuaikan dengan usia:</p>
<ul>
<li>kelas 1 dan 2: memasukkan pensil ke botol dan makan kerupuk,</li>
<li>kelas 3 dan 4: estafet kelereng dengan sendok dan balap karung,</li>
<li>kelas 5 dan 6: tarik tambang dan bakiak beregu.</li>
</ul>
<p>Yang dinilai bukan hanya siapa yang paling cepat, tetapi juga sportivitas. Pemenang mendapat hadiah alat tulis yang dibagikan setelah upacara 17 Agustus.</p>'),
	array('2026-09-24 11:00:00', 1, 'Pendidikan', 'Belajar Bangun Datar dengan Lidi dan Plastisin', 'Segitiga, persegi', '
<p>Pelajaran matematika kelas 4 tentang bangun datar dibuat lebih nyata. Siswa diminta membawa lidi dan plastisin dari rumah, lalu membentuk segitiga, persegi, dan trapesium di atas meja.</p>
<p>Dengan memegang sendiri bangun yang dibuatnya, siswa lebih mudah menghitung jumlah sisi dan sudut, membandingkan panjang sisi, dan melihat perbedaan persegi dengan persegi panjang. Setelah itu mereka menggambar hasilnya di buku tulis dan menuliskan sifat-sifat setiap bangun.</p>
<p>Guru kelas berencana memakai cara yang sama untuk materi bangun ruang di kelas 5, dengan kerangka kubus dan balok dari lidi.</p>'),
	array('2026-11-10 10:00:00', 1, 'Pendidikan', 'Mengenang Jasa Pahlawan pada 10 November', 'theme/images/profilsd.jpg', '
<p>Spanduk "Selamat Hari Pahlawan" terpasang di gerbang sekolah menyambut peringatan 10 November. Pada hari itu, siswa mengikuti upacara bendera dan mengheningkan cipta untuk para pahlawan.</p>
<p>Di kelas, guru mengajak siswa mengenal pahlawan nasional, termasuk tokoh-tokoh dari Jawa Tengah. Siswa kelas tinggi menulis surat pendek untuk pahlawan pilihan mereka, sedangkan siswa kelas rendah mewarnai gambar dan menceritakan apa yang mereka ketahui tentang tokoh tersebut.</p>
<p>Menurut para guru, menjadi pahlawan masa kini bisa dimulai dari hal kecil: jujur, disiplin, dan peduli pada lingkungan sekitar.</p>'),
	array('2026-11-18 10:00:00', 1, 'Pendidikan', 'Imunisasi BIAS Bersama Petugas Puskesmas', 'Sehat itu hebat', '
<p>Petugas puskesmas datang ke sekolah untuk kegiatan Bulan Imunisasi Anak Sekolah (BIAS) bagi siswa kelas 1, 2, dan 5. Jenis vaksin untuk setiap kelas mengikuti jadwal program imunisasi dari Kementerian Kesehatan.</p>
<p>Beberapa hari sebelumnya, wali kelas membagikan surat pemberitahuan kepada orang tua. Siswa yang sedang sakit pada hari pelaksanaan dicatat dan diarahkan untuk menyusul imunisasi di puskesmas.</p>
<p>Supaya anak tidak takut, guru menemani siswa saat antre dan petugas menjelaskan langkah-langkahnya dengan bahasa yang mudah dipahami. Setelah imunisasi, siswa beristirahat sebentar di kelas sebelum melanjutkan pelajaran.</p>'),
	array('2026-11-25 11:00:00', 1, 'Pendidikan', 'Hari Guru Nasional: Siswa Menulis Surat untuk Guru', 'Terima kasih, Guru', '
<p>Peringatan Hari Guru Nasional pada Rabu, 25 November 2026, dimulai dengan upacara bendera yang petugasnya para guru, sementara siswa menjadi peserta.</p>
<p>Setelah upacara, setiap kelas menyerahkan kartu ucapan buatan sendiri kepada wali kelas. Isinya beragam, dari ucapan terima kasih, cerita lucu di kelas, sampai cita-cita mereka kelak.</p>
<p>Kegiatan ditutup dengan makan bersama di halaman sekolah dari bekal yang dibawa masing-masing siswa.</p>'),
);

$pengumuman = array(
	array('2026-12-14 08:00:00', 'Pembagian Rapor Semester Ganjil 2026/2027', "Rapor semester ganjil tahun ajaran 2026/2027 dibagikan pada Sabtu, 19 Desember 2026, pukul 08.00–11.00 WIB di ruang kelas masing-masing.\n\nRapor diambil oleh orang tua atau wali siswa. Wali kelas akan menyampaikan perkembangan belajar anak secara singkat, jadi mohon datang sesuai urutan yang dibagikan wali kelas agar tidak menunggu lama."),
	array('2026-12-14 08:05:00', 'Libur Semester Ganjil dan Masuk Semester Genap', "Libur semester ganjil berlangsung dari 21 Desember 2026 sampai 2 Januari 2027.\n\nKegiatan belajar semester genap dimulai pada Senin, 4 Januari 2027, diawali upacara bendera pukul 07.00 WIB. Siswa memakai seragam merah putih lengkap."),
	array('2026-12-18 09:00:00', 'Persiapan SPMB Tahun Ajaran 2027/2028', "Jadwal dan syarat Sistem Penerimaan Murid Baru (SPMB) tahun ajaran 2027/2028 belum ditetapkan. Sekolah akan mengumumkannya di halaman ini setelah ada ketetapan dari Dinas Pendidikan Kabupaten Banyumas.\n\nSambil menunggu, orang tua calon murid bisa menyiapkan akta kelahiran, Kartu Keluarga, dan NISN anak jika sudah ada. Pendaftaran nantinya dilakukan lewat formulir PPDB online di halaman Info SPMB."),
	array('2026-10-02 07:30:00', 'Jumat Bersih Setiap Pekan', "Mulai Oktober, setiap Jumat pukul 07.00–07.45 WIB seluruh kelas melaksanakan Jumat Bersih: membersihkan kelas, halaman, dan taman di depan kelas masing-masing.\n\nSiswa dimohon membawa lap atau sapu kecil dari rumah sesuai pembagian tugas dari wali kelas."),
);

// [nama, mulai, selesai, waktu, tempat, keterangan, deskripsi]
$agenda = array(
	array('Pembagian Rapor Semester Ganjil', '2026-12-19', null, '08.00–11.00 WIB', 'Ruang kelas masing-masing', 'Rapor diambil orang tua atau wali', 'Pembagian rapor semester ganjil tahun ajaran 2026/2027 dan konsultasi singkat dengan wali kelas.'),
	array('Libur Semester Ganjil', '2026-12-21', '2027-01-02', null, null, 'Masuk kembali Senin, 4 Januari 2027', 'Libur akhir semester ganjil tahun ajaran 2026/2027.'),
	array('Hari Pertama Semester Genap', '2027-01-04', null, '07.00 WIB', 'Halaman sekolah', 'Seragam merah putih lengkap', 'Upacara bendera dan awal kegiatan belajar semester genap.'),
	array('Penilaian Tengah Semester Genap', '2027-03-08', '2027-03-12', '07.30–10.00 WIB', 'Ruang kelas masing-masing', 'Jadwal mata pelajaran dibagikan wali kelas', 'Penilaian tengah semester untuk kelas 1 sampai 6.'),
	array('Peringatan Hari Kartini', '2027-04-21', null, '07.00–11.00 WIB', 'Halaman sekolah', 'Siswa boleh memakai pakaian adat', 'Pawai pakaian adat, lomba membaca puisi, dan cerita tentang R.A. Kartini.'),
	array('Pentas Seni dan Pelepasan Kelas 6', '2027-06-12', null, '08.00–12.00 WIB', 'Halaman sekolah', 'Orang tua siswa kelas 6 diundang', 'Penampilan tari, paduan suara, dan drama dari setiap kelas, dilanjutkan pelepasan siswa kelas 6.'),
	array('Pembagian Rapor Semester Genap', '2027-06-26', null, '08.00–11.00 WIB', 'Ruang kelas masing-masing', 'Rapor diambil orang tua atau wali', 'Pembagian rapor akhir tahun ajaran 2026/2027 dan pengumuman kenaikan kelas.'),
);

// panel mengurutkan menurut id: masukkan dari yang terlama
sort($berita);
sort($pengumuman);
$st = $conn->prepare('INSERT INTO tbl_tulisan (tulisan_judul, tulisan_isi, tulisan_tanggal, tulisan_kategori_id, tulisan_kategori_nama, tulisan_views, tulisan_gambar, tulisan_pengguna_id, tulisan_author, tulisan_slug) VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?)');
foreach ($berita as $i => $b) {
	list($tgl, $kat_id, $kat, $judul, $foto, $isi) = $b;
	$berkas = 'contoh-' . ($i + 1) . '.jpg';
	if (substr($foto, -4) === '.jpg') copy("$akar/$foto", $gambar . $berkas); else sampul($gambar . $berkas, $kat, $foto);
	$isi = trim($isi); $tanda = 'Admin Sekolah'; $slug = slug($judul); $views = 20 + 37 * ($i + 1) % 140;
	$st->bind_param('sssisisss', $judul, $isi, $tgl, $kat_id, $kat, $views, $berkas, $tanda, $slug);
	$st->execute() or exit("Gagal: $judul\n");
}
$st = $conn->prepare('INSERT INTO tbl_pengumuman (pengumuman_tanggal, pengumuman_judul, pengumuman_deskripsi, pengumuman_author) VALUES (?, ?, ?, ?)');
foreach ($pengumuman as $p) {
	$tanda = TANDA;
	$st->bind_param('ssss', $p[0], $p[1], $p[2], $tanda);
	$st->execute() or exit("Gagal: $p[1]\n");
}
$st = $conn->prepare('INSERT INTO tbl_agenda (agenda_nama, agenda_mulai, agenda_selesai, agenda_waktu, agenda_tempat, agenda_keterangan, agenda_deskripsi, agenda_author, agenda_tanggal) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
foreach ($agenda as $a) {
	$tanda = TANDA; $dibuat = '2026-12-14 08:00:00';
	$st->bind_param('sssssssss', $a[0], $a[1], $a[2], $a[3], $a[4], $a[5], $a[6], $tanda, $dibuat);
	$st->execute() or exit("Gagal: $a[0]\n");
}
printf("Terpasang: %d berita, %d pengumuman, %d agenda.\n", count($berita), count($pengumuman), count($agenda));
