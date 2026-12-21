<?php
$title = "Data Orang Tua"; // Judulnya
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

						<nav aria-label="breadcrumb">
							<ol class="breadcrumb bg-primary text-white-all">
								<li class="breadcrumb-item active" aria-current="page">Ubah Data Orang Tua</li>
							</ol>
						</nav>

						<?php
						include ('../../config/connection.php');
						$data = mysqli_query($conn, "SELECT a.*, b.Id_Identitas_Siswa as id_identitas FROM orang_tua_wali a 
                										LEFT JOIN identitas_siswa b ON a.Id_Identitas_Siswa = b.Id_Identitas_Siswa 
                										WHERE Id_Orang_Tua_Wali = '" . (int) ($_GET['id'] ?? 0) . "'
											") or die('Terjadi kesalahan database.');

						if (mysqli_num_rows($data) != 1) {
							echo "<script>window.location.href = 'tampilData.php';</script>";
						}

						foreach ($data as $row) {
							?>

							<!-- Ubah Data -->
							<form class="needs-validation" novalidate="" action="../../controller/admin/ortu.php"
								method="POST">
								<div class="modal-body">
									<!-- Id data -->
									<input type="hidden" name="id" value="<?= e($row['Id_Orang_Tua_Wali']); ?>">

									<!-- Peserta -->
									<div class="section-title mt-0 ">Data Peserta</div>
									<div class="form-group">
										<label for="isian-peserta">Peserta</label>
										<select id="isian-peserta" class="form-control" name="peserta" required="">
											<option value=""> ~~~ PILIH PESERTA ~~~ </option>
											<?php
											include ('../../config/connection.php');
											$data = mysqli_query($conn, "SELECT Id_Identitas_Siswa, NISN, Nama_Peserta_Didik FROM identitas_siswa WHERE status_ortu = 0");
											foreach ($data as $r) {
												?>
												<option value="<?= e($r['Id_Identitas_Siswa']); ?>" <?php if ($row['id_identitas'] == $r['Id_Identitas_Siswa']) {
													  echo 'selected';
												  } ?>>
													<?= e($r['NISN'] . " | " . $r['Nama_Peserta_Didik']); ?></option>
											<?php } ?>
											<!-- identitas diri -->
											<?php
											include ('../../config/connection.php');
											$data = mysqli_query($conn, "SELECT Id_Identitas_Siswa, NISN, Nama_Peserta_Didik FROM identitas_siswa WHERE Id_Identitas_Siswa = '$row[id_identitas]'");
											foreach ($data as $s) {
												?>
												<option value="<?= e($s['Id_Identitas_Siswa']); ?>" <?php echo 'selected'; ?>>
													<?= e($s['NISN'] . " | " . $s['Nama_Peserta_Didik']); ?></option>
											<?php } ?>
										</select>
									</div>

									<!-- Ayah -->
									<div class="section-title mt-0 ">Data Ayah</div>
									<div class="form-group">
										<label for="isian-nama_ayah">Nama Ayah</label>
										<input id="isian-nama_ayah" type="text" class="form-control" name="nama_ayah" required=""
											value="<?= e($row['Nama_Ayah']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-status_ayah">Status Ayah</label>
										<input id="isian-status_ayah" type="text" class="form-control" name="status_ayah" maxlength="10" required=""
											value="<?= e($row['Status_Ayah']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>

									<div class="form-group">
										<label for="isian-tanggal_lahir_ayah">Tanggal Lahir Ayah</label>
										<input id="isian-tanggal_lahir_ayah" type="date" class="form-control" name="tanggal_lahir_ayah" required=""
											value="<?= e($row['Tgl_Lahir_Ayah']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-telepon_ayah">Telepon Ayah</label>
										<input id="isian-telepon_ayah" type="number" class="form-control" name="telepon_ayah" required=""
											value="<?= e($row['Telepon_Ayah']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-pendidikan_terakhir_ayah">Pendidikan Terakhir Ayah</label>
										<input id="isian-pendidikan_terakhir_ayah" type="text" class="form-control" name="pendidikan_terakhir_ayah" required=""
											value="<?= e($row['Pendidikan_Terakhir_Ayah']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-pekerjaan_ayah">Pekerjaan Ayah</label>
										<input id="isian-pekerjaan_ayah" type="text" class="form-control" name="pekerjaan_ayah" required=""
											value="<?= e($row['Pekerjaan_Ayah']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-penghasilan_ayah">Penghasilan Ayah</label>
										<input id="isian-penghasilan_ayah" type="text" class="form-control" name="penghasilan_ayah" required=""
											value="<?= e($row['Penghasilan_Ayah']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-alamat_ayah">Alamat Ayah</label>
										<textarea id="isian-alamat_ayah" type="text" class="form-control" name="alamat_ayah" required=""
											style="height:80px"><?= e($row['Alamat_Ayah']); ?></textarea>
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>

									<!-- Ibu -->
									<div class="section-title mt-0 ">Data Ibu</div>
									<div class="form-group">
										<label for="isian-nama_ibu">Nama Ibu</label>
										<input id="isian-nama_ibu" type="text" class="form-control" name="nama_ibu" required=""
											value="<?= e($row['Nama_Ibu']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-status_ibu">Status Ibu</label>
										<input id="isian-status_ibu" type="text" class="form-control" name="status_ibu" required=""
											value="<?= e($row['Status_Ibu']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-tanggal_lahir_ibu">Tanggal Lahir Ibu</label>
										<input id="isian-tanggal_lahir_ibu" type="date" class="form-control" name="tanggal_lahir_ibu" required=""
											value="<?= e($row['Tgl_Lahir_Ibu']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-telepon_ibu">Telepon Ibu</label>
										<input id="isian-telepon_ibu" type="number" class="form-control" name="telepon_ibu" required=""
											value="<?= e($row['Telepon_Ibu']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-pendidikan_terakhir_ibu">Pendidikan Terakhir Ibu</label>
										<input id="isian-pendidikan_terakhir_ibu" type="text" class="form-control" name="pendidikan_terakhir_ibu" required=""
											value="<?= e($row['Pendidikan_Terakhir_Ibu']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-pekerjaan_ibu">Pekerjaan Ibu</label>
										<input id="isian-pekerjaan_ibu" type="text" class="form-control" name="pekerjaan_ibu" required=""
											value="<?= e($row['Pekerjaan_Ibu']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-penghasilan_ibu">Penghasilan Ibu</label>
										<input id="isian-penghasilan_ibu" type="text" class="form-control" name="penghasilan_ibu" required=""
											value="<?= e($row['Penghasilan_Ibu']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-alamat_ibu">Alamat Ibu</label>
										<textarea id="isian-alamat_ibu" type="text" class="form-control" name="alamat_ibu" required=""
											style="height:80px"><?= e($row['Alamat_Ibu']); ?></textarea>
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>

									<!-- Wali -->
									<div class="section-title mt-0 ">Data Wali</div>
									<div class="form-group">
										<label for="isian-nama_wali">Nama Wali</label>
										<input id="isian-nama_wali" type="text" class="form-control" name="nama_wali" required=""
											value="<?= e($row['Nama_Wali']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-status_wali">Status Wali</label>
										<input id="isian-status_wali" type="text" class="form-control" name="status_wali" required=""
											value="<?= e($row['Status_Wali']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-tanggal_lahir_wali">Tanggal Lahir Wali</label>
										<input id="isian-tanggal_lahir_wali" type="date" class="form-control" name="tanggal_lahir_wali" required=""
											value="<?= e($row['Tgl_Lahir_Wali']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-telepon_wali">Telepon Wali</label>
										<input id="isian-telepon_wali" type="number" class="form-control" name="telepon_wali" required=""
											value="<?= e($row['Telepon_Wali']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-pendidikan_terakhir_wali">Pendidikan Terakhir Wali</label>
										<input id="isian-pendidikan_terakhir_wali" type="text" class="form-control" name="pendidikan_terakhir_wali" required=""
											value="<?= e($row['Pendidikan_Terakhir_Wali']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-pekerjaan_wali">Pekerjaan Wali</label>
										<input id="isian-pekerjaan_wali" type="text" class="form-control" name="pekerjaan_wali" required=""
											value="<?= e($row['Pekerjaan_Wali']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-penghasilan_wali">Penghasilan Wali</label>
										<input id="isian-penghasilan_wali" type="text" class="form-control" name="penghasilan_wali" required=""
											value="<?= e($row['Penghasilan_Wali']); ?>">
										<!-- Validation -->
										<div class="valid-feedback"> Baguss! </div>
										<div class="invalid-feedback"> Wajib Diisi! </div>
										<!-- End Validation -->
									</div>
									<div class="form-group">
										<label for="isian-alamat_wali">Alamat Wali</label>
										<textarea id="isian-alamat_wali" type="text" class="form-control" name="alamat_wali" required=""
											style="height:80px"><?= e($row['Alamat_Wali']); ?></textarea>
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