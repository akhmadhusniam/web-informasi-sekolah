<?php
$title = "Data Orang Tua"; // Judulnya
require ("../template/header.php"); // include headernya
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
								<li class="breadcrumb-item active" aria-current="page">Tambah Data Orang Tua</li>
							</ol>
						</nav>

						<!-- Tambah Data -->
						<form class="needs-validation" novalidate="" action="../../controller/admin/ortu.php"
							method="POST">
							<div class="modal-body">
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
											<option value="<?= e($r['Id_Identitas_Siswa']); ?>">
												<?= e($r['NISN'] . " | " . $r['Nama_Peserta_Didik']); ?></option>
										<?php } ?>
									</select>
								</div>

								<!-- Ayah -->
								<div class="section-title mt-0 ">Data Ayah</div>
								<div class="form-group">
									<label for="isian-nama_ayah">Nama Ayah</label>
									<input id="isian-nama_ayah" type="text" class="form-control" name="nama_ayah" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-status_ayah">Status Ayah</label>
									<input id="isian-status_ayah" type="text" class="form-control" name="status_ayah" maxlength="10" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>

								<div class="form-group">
									<label for="isian-tanggal_lahir_ayah">Tanggal Lahir Ayah</label>
									<input id="isian-tanggal_lahir_ayah" type="date" class="form-control" name="tanggal_lahir_ayah" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-telepon_ayah">Telepon Ayah</label>
									<input id="isian-telepon_ayah" type="number" class="form-control" name="telepon_ayah" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-pendidikan_terakhir_ayah">Pendidikan Terakhir Ayah</label>
									<input id="isian-pendidikan_terakhir_ayah" type="text" class="form-control" name="pendidikan_terakhir_ayah" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-pekerjaan_ayah">Pekerjaan Ayah</label>
									<input id="isian-pekerjaan_ayah" type="text" class="form-control" name="pekerjaan_ayah" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-penghasilan_ayah">Penghasilan Ayah</label>
									<input id="isian-penghasilan_ayah" type="date" class="form-control" name="penghasilan_ayah" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-alamat_ayah">Alamat Ayah</label>
									<textarea id="isian-alamat_ayah" type="text" class="form-control" name="alamat_ayah" required=""
										style="height:80px"></textarea>
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>

								<!-- Ibu -->
								<div class="section-title mt-0 ">Data Ibu</div>
								<div class="form-group">
									<label for="isian-nama_ibu">Nama Ibu</label>
									<input id="isian-nama_ibu" type="text" class="form-control" name="nama_ibu" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-status_ibu">Status Ibu</label>
									<input id="isian-status_ibu" type="text" class="form-control" name="status_ibu" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-tanggal_lahir_ibu">Tanggal Lahir Ibu</label>
									<input id="isian-tanggal_lahir_ibu" type="date" class="form-control" name="tanggal_lahir_ibu" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-telepon_ibu">Telepon Ibu</label>
									<input id="isian-telepon_ibu" type="number" class="form-control" name="telepon_ibu" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-pendidikan_terakhir_ibu">Pendidikan Terakhir Ibu</label>
									<input id="isian-pendidikan_terakhir_ibu" type="text" class="form-control" name="pendidikan_terakhir_ibu" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-pekerjaan_ibu">Pekerjaan Ibu</label>
									<input id="isian-pekerjaan_ibu" type="text" class="form-control" name="pekerjaan_ibu" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-penghasilan_ibu">Penghasilan Ibu</label>
									<input id="isian-penghasilan_ibu" type="date" class="form-control" name="penghasilan_ibu" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-alamat_ibu">Alamat Ibu</label>
									<textarea id="isian-alamat_ibu" type="text" class="form-control" name="alamat_ibu" required=""
										style="height:80px"></textarea>
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>

								<!-- Wali -->
								<div class="section-title mt-0 ">Data Wali</div>
								<div class="form-group">
									<label for="isian-nama_wali">Nama Wali</label>
									<input id="isian-nama_wali" type="text" class="form-control" name="nama_wali" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-status_wali">Status Wali</label>
									<input id="isian-status_wali" type="text" class="form-control" name="status_wali" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-tanggal_lahir_wali">Tanggal Lahir Wali</label>
									<input id="isian-tanggal_lahir_wali" type="date" class="form-control" name="tanggal_lahir_wali" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-telepon_wali">Telepon Wali</label>
									<input id="isian-telepon_wali" type="number" class="form-control" name="telepon_wali" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-pendidikan_terakhir_wali">Pendidikan Terakhir Wali</label>
									<input id="isian-pendidikan_terakhir_wali" type="text" class="form-control" name="pendidikan_terakhir_wali" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-pekerjaan_wali">Pekerjaan Wali</label>
									<input id="isian-pekerjaan_wali" type="text" class="form-control" name="pekerjaan_wali" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-penghasilan_wali">Penghasilan Wali</label>
									<input id="isian-penghasilan_wali" type="date" class="form-control" name="penghasilan_wali" required="">
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<div class="form-group">
									<label for="isian-alamat_wali">Alamat Wali</label>
									<textarea id="isian-alamat_wali" type="text" class="form-control" name="alamat_wali" required=""
										style="height:80px"></textarea>
									<!-- Validation -->
									<div class="valid-feedback"> Baguss! </div>
									<div class="invalid-feedback"> Wajib Diisi! </div>
									<!-- End Validation -->
								</div>
								<br>
								<div class="modal-footer bg-whitesmoke br">
									<a href="tampilData.php" type="button" class="btn btn-secondary">Batal</a>
									<button class="btn btn-primary" name="tambahData">Simpan</button>
								</div>
							</div>
						</form>
						<!-- penutup Tambah Data -->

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