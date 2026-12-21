<?php
$title = "Data Siswa"; // Judulnya
require ("../template/header.php"); // include headernya

if (!isset($_GET['id'])) {
	echo "<script>window.location.href = 'tampilData.php';</script>";
}
?>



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
						<a href="tampilData.php" type="button" class="btn btn-primary daterange-btn icon-left btn-icon">
							<i class="fas fa-arrow-left"></i> Kembali
						</a>
					</div>
					<div class="card-body">

						<div class="section-title mt-0 ml-4">Ubah Data Peserta</div>

						<?php
						include ('../../config/connection.php');
						$data = mysqli_query($conn, "SELECT * FROM identitas_siswa WHERE Id_Identitas_Siswa = '" . (int) ($_GET['id'] ?? 0) . "'") or die('Terjadi kesalahan database.');

						if (mysqli_num_rows($data) != 1) {
							echo "<script>window.location.href = 'tampilData.php';</script>";
						}

						foreach ($data as $row) {
							?>

							<!-- Ubah Data -->
							<form class="needs-validation" novalidate="" action="../../controller/admin/siswa.php"
								method="POST">
								<div class="modal-body">
									<!-- Id data -->
									<input type="hidden" name="id" value="<?= e($row['Id_Identitas_Siswa']); ?>">

									<div class="form-group">
										<label for="isian-nisn">NISN</label>
										<input id="isian-nisn" type="number" class="form-control" name="nisn" required="" minlength="10"
											value="<?= e($row['NISN']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Minimal 10 kata</div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-no_kk">No. KK</label>
										<input id="isian-no_kk" type="text" class="form-control" name="no_kk" required="" minlength="16"
											value="<?= e($row['No_KK']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Minimal 16 kata</div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-nik">NIK</label>
										<input id="isian-nik" type="text" class="form-control" name="nik" required="" minlength="16"
											value="<?= e($row['NIK']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Minimal 16 kata </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-nama_panggilan">Nama Panggilan</label>
										<input id="isian-nama_panggilan" type="text" class="form-control" name="nama_panggilan" required=""
											value="<?= e($row['Nama_Panggilan']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-nama_lengkap">Nama Lengkap Peserta Didik</label>
										<input id="isian-nama_lengkap" type="text" class="form-control" name="nama_lengkap" required=""
											value="<?= e($row['Nama_Peserta_Didik']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-tempat_lahir">Tempat Lahir</label>
										<input id="isian-tempat_lahir" type="text" class="form-control" name="tempat_lahir" required=""
											value="<?= e($row['Tempat_Lahir']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-tanggal_lahir">Tanggal Lahir</label>
										<input id="isian-tanggal_lahir" type="date" class="form-control" name="tanggal_lahir" required=""
											value="<?= e($row['Tanggal_Lahir']); ?>">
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
										<input id="isian-tinggi_badan" type="number" class="form-control" name="tinggi_badan" required=""
											value="<?= e($row['Tinggi_Badan']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-berat_badan">Berat Badan (Kg)</label>
										<input id="isian-berat_badan" type="number" class="form-control" name="berat_badan" required=""
											value="<?= e($row['Berat_Badan']); ?>">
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
										<input id="isian-kewarganegaraan" type="text" class="form-control" name="kewarganegaraan" required=""
											value="<?= e($row['Kewarganegaraan']); ?>">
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
										<input id="isian-jumlah_saudara" type="number" class="form-control" name="jumlah_saudara" required=""
											value="<?= e($row['Jml_Saudara']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-jenis_tinggal">Jenis Tinggal</label>
										<input id="isian-jenis_tinggal" type="text" class="form-control" name="jenis_tinggal" required=""
											value="<?= e($row['Jenis_Tinggal']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-alamat_tinggal">Alamat Tinggal</label>
										<textarea id="isian-alamat_tinggal" type="text" class="form-control" name="alamat_tinggal" required=""
											style="height:80px"><?= e($row['Alamat_Tinggal']); ?></textarea>
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-provinsi_tinggal">Provinsi Tinggal</label>
										<input id="isian-provinsi_tinggal" type="text" class="form-control" name="provinsi_tinggal" required=""
											value="<?= e($row['Provinsi_Tinggal']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-kab_kota_tinggal">Kabupaten / Kota Tinggal</label>
										<input id="isian-kab_kota_tinggal" type="text" class="form-control" name="kab_kota_tinggal" required=""
											value="<?= e($row['Kab_Kota_Tinggal']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-kecamatan_tinggal">Kecamatan Tinggal</label>
										<input id="isian-kecamatan_tinggal" type="text" class="form-control" name="kecamatan_tinggal" required=""
											value="<?= e($row['Kec_Tinggal']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-kelurahan_tinggal">Kelurahan Tinggal</label>
										<input id="isian-kelurahan_tinggal" type="text" class="form-control" name="kelurahan_tinggal" required=""
											value="<?= e($row['Kelurahan_Tinggal']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-kode_pos">Kode POS</label>
										<input id="isian-kode_pos" type="number" class="form-control" name="kode_pos" required=""
											value="<?= e($row['Kode_POS']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-jarak_ke_sekolah">Jarak Ke Sekolah (Meter)</label>
										<input id="isian-jarak_ke_sekolah" type="number" class="form-control" name="jarak_ke_sekolah" required=""
											value="<?= e($row['Jarak_Ke_Sekolah']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-riwayat_penyakit">Riwayat Penyakit</label>
										<textarea id="isian-riwayat_penyakit" type="text" class="form-control" name="riwayat_penyakit" required=""
											style="height:80px"><?= e($row['Riwayat_Penyakit']); ?></textarea>
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<br>
									<div class="modal-footer bg-whitesmoke br">
										<a href="tampilData.php" type="button" class="btn btn-secondary">Batal</a>
										<button class="btn btn-primary" name="ubahData">Simpan</button>
									</div>
								</div>
							</form>
							<!-- penutup Tambah Data -->

						<?php } ?>

					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</section>

<!-- Penutup Isinya -->



<!-- Footer -->
<?php require ("../template/footer.php"); ?>