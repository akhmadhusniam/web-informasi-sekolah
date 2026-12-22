<?php 
	
	require_once("../../config/session.php");
	include("../../config/connection.php");
	wajib_login();

	// Tambah Data
	if (isset($_POST['tambahData'])) {
		if ($salah = nomor_salah()) {
			$_SESSION['alert'] = $salah;
			header('Location: ../../view/siswa/tambahData.php');
			exit;
		}
		$nisn 				= mysqli_real_escape_string($conn, $_POST['nisn']); 
		$no_kk 				= mysqli_real_escape_string($conn, $_POST['no_kk']); 
		$nik 				= mysqli_real_escape_string($conn, $_POST['nik']); 
		$nama_panggilan		= mysqli_real_escape_string($conn, $_POST['nama_panggilan']); 
		$nama_lengkap		= mysqli_real_escape_string($conn, $_POST['nama_lengkap']); 
		$tempat_lahir		= mysqli_real_escape_string($conn, $_POST['tempat_lahir']); 
		$tanggal_lahir		= mysqli_real_escape_string($conn, $_POST['tanggal_lahir']); 
		$jenis_kelamin		= mysqli_real_escape_string($conn, $_POST['jenis_kelamin']); 
		$agama				= mysqli_real_escape_string($conn, $_POST['agama']); 
		$gol_darah			= mysqli_real_escape_string($conn, $_POST['gol_darah']); 
		$tinggi_badan		= mysqli_real_escape_string($conn, $_POST['tinggi_badan']);
		$berat_badan		= mysqli_real_escape_string($conn, $_POST['berat_badan']); 
		$suku				= mysqli_real_escape_string($conn, $_POST['suku']);
		$bahasa				= mysqli_real_escape_string($conn, $_POST['bahasa']);
		$kewarganegaraan	= mysqli_real_escape_string($conn, $_POST['kewarganegaraan']);
		$status_anak		= mysqli_real_escape_string($conn, $_POST['status_anak']);
		$anak_ke			= mysqli_real_escape_string($conn, $_POST['anak_ke']);
		$jumlah_saudara		= mysqli_real_escape_string($conn, $_POST['jumlah_saudara']);
		$jenis_tinggal		= mysqli_real_escape_string($conn, $_POST['jenis_tinggal']);
		$alamat_tinggal		= mysqli_real_escape_string($conn, $_POST['alamat_tinggal']);
		$provinsi_tinggal	= mysqli_real_escape_string($conn, $_POST['provinsi_tinggal']);
		$kab_kota_tinggal	= mysqli_real_escape_string($conn, $_POST['kab_kota_tinggal']);
		$kecamatan_tinggal	= mysqli_real_escape_string($conn, $_POST['kecamatan_tinggal']);
		$kelurahan_tinggal	= mysqli_real_escape_string($conn, $_POST['kelurahan_tinggal']);
		$kode_pos			= mysqli_real_escape_string($conn, $_POST['kode_pos']);
		$jarak_ke_sekolah	= mysqli_real_escape_string($conn, $_POST['jarak_ke_sekolah']);
		$riwayat_penyakit	= mysqli_real_escape_string($conn, $_POST['riwayat_penyakit']);
		$tgl_buat 			= date('Y-m-d H:i:s');
		$kode 				= buat_kode();
		$kode_hash 			= hash_kode($kode);

		$query = mysqli_query($conn, "INSERT INTO identitas_siswa SET NISN = '$nisn',
																	  No_KK = '$no_kk',
																	  NIK = '$nik',
																	  Nama_Panggilan = '$nama_panggilan',
																	  Nama_Peserta_Didik = '$nama_lengkap',
																	  Tempat_Lahir = '$tempat_lahir',
																	  Tanggal_Lahir = '$tanggal_lahir',
																	  Jenis_Kelamin = '$jenis_kelamin',
																	  Agama = '$agama',
																	  Gol_Darah = '$gol_darah',
																	  Tinggi_Badan = '$tinggi_badan',
																	  Berat_Badan = '$berat_badan',
																	  Suku = '$suku',
																	  Bahasa = '$bahasa',
																	  Kewarganegaraan = '$kewarganegaraan',
																	  Status_Anak = '$status_anak',
																	  Anak_Ke = '$anak_ke',
																	  Jml_Saudara = '$jumlah_saudara',
																	  Jenis_Tinggal = '$jenis_tinggal',
																	  Alamat_Tinggal = '$alamat_tinggal',
																	  Provinsi_Tinggal = '$provinsi_tinggal',
																	  Kab_Kota_Tinggal = '$kab_kota_tinggal',
																	  Kec_Tinggal = '$kecamatan_tinggal',
																	  Kelurahan_Tinggal = '$kelurahan_tinggal',
																	  Kode_POS = '$kode_pos',
																	  Jarak_ke_Sekolah = '$jarak_ke_sekolah',
																	  Riwayat_Penyakit = '$riwayat_penyakit',
																	  kode_daftar = '$kode_hash',
																	  tgl_buat = '$tgl_buat' ");

		if($query) {
			$_SESSION['alert'] = '<div class="alert alert-success alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Berhasil</div>
			                          Data berhasil ditambahkan.
			                        </div>
			                      </div>';
			$_SESSION['alert'] .= kotak_kode($kode, $_POST['nama_lengkap']);
			header('Location: ../../view/siswa/tampilData.php');
		} else {
			$_SESSION['alert'] = '<div class="alert alert-danger alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Gagal</div>
			                          Data gagal ditambahkan.
			                        </div>
			                      </div>';
			if (mysqli_errno($conn) == 1062) $_SESSION['alert'] = pesan_ganda();
			header('Location: ../../view/siswa/tampilData.php');
		}
	}

	// Ubah Data
	if (isset($_POST['ubahData'])) {
		if ($salah = nomor_salah()) {
			$_SESSION['alert'] = $salah;
			header('Location: ../../view/siswa/tampilData.php');
			exit;
		}
		$id 				= (int) $_POST['id'];
		$nisn 				= mysqli_real_escape_string($conn, $_POST['nisn']); 
		$no_kk 				= mysqli_real_escape_string($conn, $_POST['no_kk']); 
		$nik 				= mysqli_real_escape_string($conn, $_POST['nik']); 
		$nama_panggilan		= mysqli_real_escape_string($conn, $_POST['nama_panggilan']); 
		$nama_lengkap		= mysqli_real_escape_string($conn, $_POST['nama_lengkap']); 
		$tempat_lahir		= mysqli_real_escape_string($conn, $_POST['tempat_lahir']); 
		$tanggal_lahir		= mysqli_real_escape_string($conn, $_POST['tanggal_lahir']); 
		$jenis_kelamin		= mysqli_real_escape_string($conn, $_POST['jenis_kelamin']); 
		$agama				= mysqli_real_escape_string($conn, $_POST['agama']); 
		$gol_darah			= mysqli_real_escape_string($conn, $_POST['gol_darah']); 
		$tinggi_badan		= mysqli_real_escape_string($conn, $_POST['tinggi_badan']);
		$berat_badan		= mysqli_real_escape_string($conn, $_POST['berat_badan']); 
		$suku				= mysqli_real_escape_string($conn, $_POST['suku']);
		$bahasa				= mysqli_real_escape_string($conn, $_POST['bahasa']);
		$kewarganegaraan	= mysqli_real_escape_string($conn, $_POST['kewarganegaraan']);
		$status_anak		= mysqli_real_escape_string($conn, $_POST['status_anak']);
		$anak_ke			= mysqli_real_escape_string($conn, $_POST['anak_ke']);
		$jumlah_saudara		= mysqli_real_escape_string($conn, $_POST['jumlah_saudara']);
		$jenis_tinggal		= mysqli_real_escape_string($conn, $_POST['jenis_tinggal']);
		$alamat_tinggal		= mysqli_real_escape_string($conn, $_POST['alamat_tinggal']);
		$provinsi_tinggal	= mysqli_real_escape_string($conn, $_POST['provinsi_tinggal']);
		$kab_kota_tinggal	= mysqli_real_escape_string($conn, $_POST['kab_kota_tinggal']);
		$kecamatan_tinggal	= mysqli_real_escape_string($conn, $_POST['kecamatan_tinggal']);
		$kelurahan_tinggal	= mysqli_real_escape_string($conn, $_POST['kelurahan_tinggal']);
		$kode_pos			= mysqli_real_escape_string($conn, $_POST['kode_pos']);
		$jarak_ke_sekolah	= mysqli_real_escape_string($conn, $_POST['jarak_ke_sekolah']);
		$riwayat_penyakit	= mysqli_real_escape_string($conn, $_POST['riwayat_penyakit']);

		$query = mysqli_query($conn, "UPDATE identitas_siswa SET NISN = '$nisn',
																 No_KK = '$no_kk',
																 NIK = '$nik',
																 Nama_Panggilan = '$nama_panggilan',
																 Nama_Peserta_Didik = '$nama_lengkap',
																 Tempat_Lahir = '$tempat_lahir',
																 Tanggal_Lahir = '$tanggal_lahir',
																 Jenis_Kelamin = '$jenis_kelamin',
																 Agama = '$agama',
																 Gol_Darah = '$gol_darah',
																 Tinggi_Badan = '$tinggi_badan',
																 Berat_Badan = '$berat_badan',
																 Suku = '$suku',
																 Bahasa = '$bahasa',
																 Kewarganegaraan = '$kewarganegaraan',
																 Status_Anak = '$status_anak',
																 Anak_Ke = '$anak_ke',
																 Jml_Saudara = '$jumlah_saudara',
																 Jenis_Tinggal = '$jenis_tinggal',
																 Alamat_Tinggal = '$alamat_tinggal',
																 Provinsi_Tinggal = '$provinsi_tinggal',
																 Kab_Kota_Tinggal = '$kab_kota_tinggal',
																 Kec_Tinggal = '$kecamatan_tinggal',
																 Kelurahan_Tinggal = '$kelurahan_tinggal',
																 Kode_POS = '$kode_pos',
																 Jarak_ke_Sekolah = '$jarak_ke_sekolah',
																 Riwayat_Penyakit = '$riwayat_penyakit'  
									  					WHERE Id_Identitas_Siswa = '$id' ");

		if($query) {
			$_SESSION['alert'] = '<div class="alert alert-success alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Berhasil</div>
			                          Data berhasil diubah.
			                        </div>
			                      </div>';
			header('Location: ../../view/siswa/tampilData.php');
		} else {
			$_SESSION['alert'] = '<div class="alert alert-danger alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Gagal</div>
			                          Data gagal diubah.
			                        </div>
			                      </div>';
			if (mysqli_errno($conn) == 1062) $_SESSION['alert'] = pesan_ganda();
			header('Location: ../../view/siswa/tampilData.php');
		}
	}

	// Kode pendaftaran baru: kode lama langsung tidak berlaku
	if (isset($_GET['kodeBaru'])) {
		$id = (int) $_GET['kodeBaru'];
		$kode = buat_kode();
		$kode_hash = hash_kode($kode);
		$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT Nama_Peserta_Didik FROM identitas_siswa WHERE Id_Identitas_Siswa = $id"));
		if ($row && mysqli_query($conn, "UPDATE identitas_siswa SET kode_daftar = '$kode_hash' WHERE Id_Identitas_Siswa = $id")) {
			$_SESSION['alert'] = kotak_kode($kode, $row['Nama_Peserta_Didik']);
		} else {
			$_SESSION['alert'] = '<div class="alert alert-danger" id="alert">Kode baru gagal dibuat.</div>';
		}
		header('Location: ../../view/siswa/tampilData.php');
		exit;
	}

	// Hapus Data
	if (isset($_GET['hapusData'])) {
		$id = (int) $_GET['hapusData'];

		mysqli_query($conn, "DELETE FROM administrasi WHERE id_identitas_siswa = $id"); // modul biaya sudah dibuang; sisa barisnya jangan mengunci penghapusan
		$query = mysqli_query($conn, "DELETE FROM identitas_siswa WHERE Id_Identitas_Siswa = $id");

		if($query) {
			$_SESSION['alert'] = '<div class="alert alert-success alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Berhasil</div>
			                          Data berhasil dihapus.
			                        </div>
			                      </div>';
			header('Location: ../../view/siswa/tampilData.php');
		} else {
			$_SESSION['alert'] = '<div class="alert alert-danger alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Gagal</div>
			                          ' . (mysqli_errno($conn) == 1451 ? 'Siswa ini masih punya data orang tua. Hapus data itu dulu.' : 'Data gagal dihapus.') . '
			                        </div>
			                      </div>';
			header('Location: ../../view/siswa/tampilData.php');
		}
	}

?>