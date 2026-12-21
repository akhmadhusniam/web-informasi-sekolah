<?php
require_once("../../config/session.php");
$title = "Pendaftaran Peserta Didik Baru"; // Judulnya
// require("../template/header.php"); // include headernya
?>
<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
	<title><?= $title; ?> | PPDB</title>
	<link rel="icon" href="../../assets/img/avatar/icone.png">

	<!-- General CSS Files -->
	<link rel="stylesheet" href="../../assets/bootstrap-4/css/bootstrap.min.css">
	<link rel="stylesheet" href="../../assets/fontawesome/css/all.min.css">
	<link rel="stylesheet" href="../../assets/dataTables/css/dataTables.bootstrap4.min.css">

	<!-- CSS Libraries -->

	<!-- Template CSS -->
	<link rel="stylesheet" href="../../assets/css/style.css">
	<link rel="stylesheet" href="../../assets/css/components.css">

	<!-- General JS Scripts -->
	<script src="../../assets/bootstrap-4/js/jquery-3.3.1.min.js"></script>
	<script src="../../assets/bootstrap-4/js/popper.min.js"></script>
	<script src="../../assets/bootstrap-4/js/bootstrap.min.js"></script>
	<script src="../../assets/bootstrap-4/js/jquery.nicescroll.min.js"></script>
	<script src="../../assets/bootstrap-4/js/moment.min.js"></script>
	<script src="../../assets/js/stisla.js"></script>
	<script src="../../assets/dataTables/js/jquery.dataTables.js"></script>
	<script src="../../assets/dataTables/js/dataTables.bootstrap4.min.js"></script>

	<!-- JS Libraies -->

	<!-- Template JS File -->
	<script src="../../assets/js/scripts.js"></script>
	<script src="../../assets/js/custom.js"></script>
</head>

<body>
	<div id="app">
		<div class="main-wrapper">
			<div class="navbar-bg"></div>
			<?php if (isset($_SESSION['namaPeserta'])) { ?>
				<nav class="navbar navbar-expand-lg main-navbar">
					<form class="form-inline mr-auto">
						<ul class="navbar-nav mr-3">
							<li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg" aria-label="Menu"><i
										class="fas fa-bars"></i></a></li>
						</ul>
					</form>
					<ul class="navbar-nav navbar-right">
						<!-- klo mau nambah menu notifikasi langsung ke websitenya aja (https://getstisla.com/) -->
						<li class="dropdown"><a href="#" data-toggle="dropdown"
								class="nav-link dropdown-toggle nav-link-lg nav-link-user">
								<img alt="image" src="../../assets/img/avatar/avatar-1.png" class="rounded-circle mr-1">
								<div class="d-sm-none d-lg-inline-block"><?= e($_SESSION['namaPeserta']); ?></div>
							</a>
							<div class="dropdown-menu dropdown-menu-right">
								<!-- <div class="dropdown-title">Logged in 5 min ago</div> -->
								<a href="../../controller/admin/daftar.php?logout"
									class="dropdown-item has-icon text-danger">
									<i class="fas fa-sign-out-alt"></i> Keluar
								</a>
							</div>
						</li>
					</ul>
				</nav>

				<!-- SIDEBAR -->
				<div class="main-sidebar">
					<aside id="sidebar-wrapper">
						<div class="sidebar-brand">
							<a href="index.php"><img src="../../assets/img/avatar/icone.png" alt="" width="30px"> PPDB</a>
						</div>
						<div class="sidebar-brand sidebar-brand-sm">
							<a href="index.php"><img src="../../assets/img/avatar/icone.png" alt="PPDB" width="47px"></a>
						</div>
						<ul class="sidebar-menu">
							<li class="menu-header">Menu</li>
							<li class="nav-item dropdown active">
								<a href="#" class="nav-link has-dropdown"><i class="fas fa-book"></i><span>Data</span></a>
								<ul class="dropdown-menu">
									<li class="active"><a class="nav-link" href="daftarSiswa.php">Data Siswa</a></li>
									<li><a class="nav-link" href="daftarOrtu.php">Data Orang Tua</a></li>
								</ul>
							</li>
						</ul>

						<div class="mt-4 mb-4 p-3 hide-sidebar-mini">
							<button class="btn btn-primary btn-lg btn-block btn-icon-split"
								onclick="cetak(<?= e(json_encode($_SESSION['nisnPeserta'])); ?>)">
								<i class="fas fa-sign-out-alt"></i> Cetak Kartu Peserta
							</button>
						</div>
					</aside>
				</div>
			<?php } else {
				echo '<style>.main-content { padding-left: 30px; } .navbar { left: 30px; }</style>';
			} ?>

			<!-- Main Content -->
			<div class="main-content">



				<!-- Isinya -->

				<section class="section">
					<div class="section-header">
						<h1><?= $title; ?></h1>
					</div>

					<?php
					if (isset($_SESSION['alert'])) {
						echo $_SESSION['alert'];
						unset($_SESSION['alert']);
					}
					?>

					<div class="section-body">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<!-- <h4>Basic DataTables</h4> -->
										<a href="index.php" type="button"
											class="btn btn-primary daterange-btn icon-left btn-icon">
											<i class="fas fa-arrow-left"></i> Halaman Utama
										</a>
									</div>
									<div class="card-body">

										<!-- Jika ada session daftar -->
										<?php if (!isset($_SESSION['namaPeserta'])) { ?>

											<div class="section-title mt-0 ml-4">Data diri peserta</div>

											<!-- Form Tambah Data Siswa -->
											<form class="needs-validation" novalidate=""
												action="../../controller/admin/daftar.php" method="POST">
												<div class="modal-body">
													<div class="form-group">
														<label for="isian-nisn">NISN</label>
														<input id="isian-nisn" type="text" class="form-control" name="nisn" required=""
															minlength="10" maxlength="10">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib 10 kata</div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-no_kk">No. KK</label>
														<input id="isian-no_kk" type="text" class="form-control" name="no_kk" required=""
															minlength="16" maxlength="16">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib 16 kata</div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-nik">NIK</label>
														<input id="isian-nik" type="text" class="form-control" name="nik" required=""
															minlength="16" maxlength="16">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib 8 kata </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-nama_panggilan">Nama Panggilan</label>
														<input id="isian-nama_panggilan" type="text" class="form-control" name="nama_panggilan"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-nama_lengkap">Nama Lengkap Peserta Didik</label>
														<input id="isian-nama_lengkap" type="text" class="form-control" name="nama_lengkap"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-tempat_lahir">Tempat Lahir</label>
														<input id="isian-tempat_lahir" type="text" class="form-control" name="tempat_lahir"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-tanggal_lahir">Tanggal Lahir</label>
														<input id="isian-tanggal_lahir" type="date" class="form-control" name="tanggal_lahir"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-jenis_kelamin">Jenis Kelamin</label>
														<select id="isian-jenis_kelamin" class="form-control" name="jenis_kelamin" required="">
															<option value=""> ~~~ PILIH JENIS KELAMIN ~~~ </option>
															<option value="Laki-Laki">Laki-Laki</option>
															<option value="Perempuan">Perempuan</option>
														</select>
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-agama">Agama</label>
														<input id="isian-agama" type="text" class="form-control" name="agama" required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-gol_darah">Gol Darah</label>
														<input id="isian-gol_darah" type="text" class="form-control" name="gol_darah"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-tinggi_badan">Tinggi Badan</label>
														<input id="isian-tinggi_badan" type="number" class="form-control" name="tinggi_badan"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-berat_badan">Berat Badan</label>
														<input id="isian-berat_badan" type="number" class="form-control" name="berat_badan"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-suku">Suku</label>
														<input id="isian-suku" type="text" class="form-control" name="suku" required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-status_anak">Status Anak</label>
														<input id="isian-status_anak" type="text" class="form-control" name="status_anak" maxlength="12" required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-bahasa">Bahasa</label>
														<input id="isian-bahasa" type="text" class="form-control" name="bahasa" required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-kewarganegaraan">Kewarganegaraan</label>
														<input id="isian-kewarganegaraan" type="text" class="form-control" name="kewarganegaraan"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>

													<div class="form-group">
														<label for="isian-anak_ke">Anak Ke</label>
														<input id="isian-anak_ke" type="number" class="form-control" name="anak_ke"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-jumlah_saudara">Jumlah Saudara</label>
														<input id="isian-jumlah_saudara" type="number" class="form-control" name="jumlah_saudara"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-jenis_tinggal">Jenis Tinggal</label>
														<input id="isian-jenis_tinggal" type="text" class="form-control" name="jenis_tinggal"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-alamat_tinggal">Alamat Tinggal</label>
														<textarea id="isian-alamat_tinggal" type="text" class="form-control" name="alamat_tinggal"
															required="" style="height:80px"></textarea>
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-provinsi_tinggal">Provinsi Tinggal</label>
														<input id="isian-provinsi_tinggal" type="text" class="form-control" name="provinsi_tinggal"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-kab_kota_tinggal">Kabupaten / Kota Tinggal</label>
														<input id="isian-kab_kota_tinggal" type="text" class="form-control" name="kab_kota_tinggal"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-kecamatan_tinggal">Kecamatan Tinggal</label>
														<input id="isian-kecamatan_tinggal" type="text" class="form-control" name="kecamatan_tinggal"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-kelurahan_tinggal">Kelurahan Tinggal</label>
														<input id="isian-kelurahan_tinggal" type="text" class="form-control" name="kelurahan_tinggal"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-kode_pos">Kode POS</label>
														<input id="isian-kode_pos" type="number" class="form-control" name="kode_pos"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-jarak_ke_sekolah">Jarak Ke Sekolah (Meter)</label>
														<input id="isian-jarak_ke_sekolah" type="number" class="form-control" name="jarak_ke_sekolah"
															required="">
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<div class="form-group">
														<label for="isian-riwayat_penyakit">Riwayat Penyakit</label>
														<textarea id="isian-riwayat_penyakit" type="text" class="form-control" name="riwayat_penyakit"
															required="" style="height:80px"></textarea>
														<!-- Validation -->
														<div class="valid-feedback"> Baguss! </div>
														<div class="invalid-feedback"> Wajib Diisi! </div>
														<!-- End Validation -->
													</div>
													<br>
													<div class="modal-footer bg-whitesmoke br">
														<button class="btn btn-primary"
															name="tambahDataSiswa">Simpan</button>
													</div>
												</div>
											</form>
											<!-- penutup Form Tambah Data -->

											<!-- jika tidak ada session data peserta -->
										<?php } else { ?>

											<?php
											$idne = "";
											if (!isset($_SESSION['nisnPeserta'])) {
												echo "<script>window.location.href = 'daftarSiswa.php';</script>";
											} else {
												$idne = $_SESSION['nisnPeserta'];
											}

											include ('../../config/connection.php');
											$data = mysqli_query($conn, "SELECT * FROM identitas_siswa WHERE NISN = '$idne'") or die('Terjadi kesalahan database.');

											if (mysqli_num_rows($data) != 1) {
												echo "<script>window.location.href = 'daftarSiswa.php';</script>";
											}

											foreach ($data as $row) {
												?>

												<div class="section-title mt-0 ml-4">Ubah Data Peserta</div>

												<!-- Ubah Data -->
												<form class="needs-validation" novalidate=""
													action="../../controller/admin/daftar.php" method="POST">
													<div class="modal-body">
														<!-- Id data -->
														<input type="hidden" name="id"
															value="<?= e($row['Id_Identitas_Siswa']); ?>">

														<div class="form-group">
															<label for="isian-nisn">NISN</label>
															<input id="isian-nisn" type="text" class="form-control" name="nisn" required=""
																minlength="10" maxlength="10" value="<?= e($row['NISN']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib 10 kata</div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-no_kk">No. KK</label>
															<input id="isian-no_kk" type="text" class="form-control" name="no_kk" required=""
																minlength="16" maxlength="16" value="<?= e($row['No_KK']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib 16 kata</div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-nik">NIK</label>
															<input id="isian-nik" type="text" class="form-control" name="nik" required=""
																minlength="16" maxlength="16" value="<?= e($row['NIK']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib 16 kata </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-nama_panggilan">Nama Panggilan</label>
															<input id="isian-nama_panggilan" type="text" class="form-control" name="nama_panggilan"
																required="" value="<?= e($row['Nama_Panggilan']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-nama_lengkap">Nama Lengkap Peserta Didik</label>
															<input id="isian-nama_lengkap" type="text" class="form-control" name="nama_lengkap"
																required="" value="<?= e($row['Nama_Peserta_Didik']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-tempat_lahir">Tempat Lahir</label>
															<input id="isian-tempat_lahir" type="text" class="form-control" name="tempat_lahir"
																required="" value="<?= e($row['Tempat_Lahir']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-tanggal_lahir">Tanggal Lahir</label>
															<input id="isian-tanggal_lahir" type="date" class="form-control" name="tanggal_lahir"
																required="" value="<?= e($row['Tanggal_Lahir']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-jenis_kelamin">Jenis Kelamin</label>
															<select id="isian-jenis_kelamin" class="form-control" name="jenis_kelamin" required="">
																<option value=""> ~~~ PILIH JENIS KELAMIN ~~~ </option>
																<option value="Laki-Laki" <?php if ($row['Jenis_Kelamin'] == 'Laki-Laki') {
																	echo 'selected';
																} ?>>Laki-Laki</option>
																<option value="Perempuan" <?php if ($row['Jenis_Kelamin'] == 'Perempuan') {
																	echo 'selected';
																} ?>>Perempuan</option>
															</select>
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-agama">Agama</label>
															<input id="isian-agama" type="text" class="form-control" name="agama" required=""
																value="<?= e($row['Agama']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-gol_darah">Gol Darah</label>
															<input id="isian-gol_darah" type="text" class="form-control" name="gol_darah"
																value="<?= e($row['Gol_Darah']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-tinggi_badan">Tinggi Badan (Cm)</label>
															<input id="isian-tinggi_badan" type="number" class="form-control" name="tinggi_badan"
																required="" value="<?= e($row['Tinggi_Badan']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-berat_badan">Berat Badan (Kg)</label>
															<input id="isian-berat_badan" type="number" class="form-control" name="berat_badan"
																required="" value="<?= e($row['Berat_Badan']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-suku">Suku</label>
															<input id="isian-suku" type="text" class="form-control" name="suku" required=""
																value="<?= e($row['Suku']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-status_anak">Status Anak</label>
															<input id="isian-status_anak" type="text" class="form-control" name="status_anak" maxlength="12" required=""
																value="<?= e($row['Status_Anak']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-bahasa">Bahasa</label>
															<input id="isian-bahasa" type="text" class="form-control" name="bahasa" required=""
																value="<?= e($row['Bahasa']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-kewarganegaraan">Kewarganegaraan</label>
															<input id="isian-kewarganegaraan" type="text" class="form-control" name="kewarganegaraan"
																required="" value="<?= e($row['Kewarganegaraan']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>

														<div class="form-group">
															<label for="isian-anak_ke">Anak Ke</label>
															<input id="isian-anak_ke" type="number" class="form-control" name="anak_ke" required=""
																value="<?= e($row['Anak_Ke']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-jumlah_saudara">Jumlah Saudara</label>
															<input id="isian-jumlah_saudara" type="number" class="form-control" name="jumlah_saudara"
																required="" value="<?= e($row['Jml_Saudara']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-jenis_tinggal">Jenis Tinggal</label>
															<input id="isian-jenis_tinggal" type="text" class="form-control" name="jenis_tinggal"
																required="" value="<?= e($row['Jenis_Tinggal']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-alamat_tinggal">Alamat Tinggal</label>
															<textarea id="isian-alamat_tinggal" type="text" class="form-control" name="alamat_tinggal"
																required=""
																style="height:80px"><?= e($row['Alamat_Tinggal']); ?></textarea>
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-provinsi_tinggal">Provinsi Tinggal</label>
															<input id="isian-provinsi_tinggal" type="text" class="form-control" name="provinsi_tinggal"
																required="" value="<?= e($row['Provinsi_Tinggal']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-kab_kota_tinggal">Kabupaten / Kota Tinggal</label>
															<input id="isian-kab_kota_tinggal" type="text" class="form-control" name="kab_kota_tinggal"
																required="" value="<?= e($row['Kab_Kota_Tinggal']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-kecamatan_tinggal">Kecamatan Tinggal</label>
															<input id="isian-kecamatan_tinggal" type="text" class="form-control" name="kecamatan_tinggal"
																required="" value="<?= e($row['Kec_Tinggal']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-kelurahan_tinggal">Kelurahan Tinggal</label>
															<input id="isian-kelurahan_tinggal" type="text" class="form-control" name="kelurahan_tinggal"
																required="" value="<?= e($row['Kelurahan_Tinggal']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-kode_pos">Kode POS</label>
															<input id="isian-kode_pos" type="number" class="form-control" name="kode_pos"
																required="" value="<?= e($row['Kode_POS']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-jarak_ke_sekolah">Jarak Ke Sekolah (Meter)</label>
															<input id="isian-jarak_ke_sekolah" type="number" class="form-control" name="jarak_ke_sekolah"
																required="" value="<?= e($row['Jarak_Ke_Sekolah']); ?>">
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<div class="form-group">
															<label for="isian-riwayat_penyakit">Riwayat Penyakit</label>
															<textarea id="isian-riwayat_penyakit" type="text" class="form-control" name="riwayat_penyakit"
																required=""
																style="height:80px"><?= e($row['Riwayat_Penyakit']); ?></textarea>
															<!-- Validation -->
															<div class="valid-feedback"> Baguss! </div>
															<div class="invalid-feedback"> Wajib Diisi! </div>
															<!-- End Validation -->
														</div>
														<br>
														<div class="modal-footer bg-whitesmoke br">
															<button class="btn btn-primary" name="ubahDataSiswa">Simpan</button>
														</div>
													</div>
												</form>
												<!-- penutup Tambah Data -->
											<?php } ?>
											<!-- Penutup Data peserta -->
										<?php } ?>

									</div>
								</div>
							</div>
						</div>
					</div>
			</div>
			</section>

			<!-- Penutup Isinya -->

			<!-- Fungsi untuk cetak -->
			<script type="text/javascript">
				function cetak(id) {
					window.open("../cetak/index.php?id=" + id, "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=50,left=100,width=900,height=460");
				}
			</script>


			<!-- Footer -->

		</div>
		<footer class="main-footer">
			<div class="footer-left">
				&copy; <?= date('Y') ?> SD Negeri 1 Sumampir
			</div>
			<div class="footer-right">
				<a href="../../../">SD Negeri 1 Sumampir</a>
			</div>
		</footer>
	</div>
	</div>

</body>

</html>