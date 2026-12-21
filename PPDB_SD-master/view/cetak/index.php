<?php
require_once("../../config/session.php");
// peserta hanya boleh mencetak kartunya sendiri, selain itu harus admin/pegawai
if (!isset($_SESSION['nisnPeserta']) || $_SESSION['nisnPeserta'] !== ($_GET['id'] ?? '')) {
	wajib_login();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<title>Kartu Peserta | PPDB</title>
	<link rel="stylesheet" type="text/css" href="../../assets/style/css/bootstrap.min.css">
</head>
<style type="text/css">
	th {
		text-align: center;
		vertical-align: none
	}

	.large {
		text-transform: uppercase;
	}

	/* kartu dibuka dari HP: lebar mengikuti layar, kolom label tidak terlipat */
	table { width: 100%; }
	td { vertical-align: top; padding: 2px 0; }
	td:first-child { white-space: nowrap; padding-right: 8px; }
	td:last-child { width: auto; overflow-wrap: anywhere; }

	@media print {
		.layar { display: none; }
	}
</style>

<body style="max-width: 900px; margin: 0 auto; padding: 0 12px; font-family: unset;">
	<br>
	<div class="container-fluid">
		<h1 style="font-size: 20px; font-weight: bold; text-align: center; margin-top: 8px;">KARTU PESERTA PPDB</h1>
		<p style="font-size: 15px;font-weight: bold;text-align: center;">
			SEKOLAH DASAR NEGERI 1 SUMAMPIR<br>
			Jl.riyanto no.10 Sumampir , Kec.Purwokerto Utara, Kab.Banyumas, Jawa Tengah<br>
			No. Telp : 0281- 633710
		</p>
		<br>

		<?php
		include ('../../config/connection.php');

		$NISN = mysqli_real_escape_string($conn, $_GET['id'] ?? '');

		$query = mysqli_query($conn, "SELECT a.NISN, a.Nama_Peserta_Didik, a.Tanggal_Lahir, a.Alamat_Tinggal, b.Nama_Ayah, b.Telepon_Ayah, b.Nama_Ibu, b.Telepon_Ibu, c.harga, c.status  FROM identitas_siswa a 
  										LEFT JOIN orang_tua_wali b 
  										ON a.Id_Identitas_Siswa = b.Id_Identitas_Siswa 
  										LEFT JOIN administrasi c 
  										ON a.Id_Identitas_Siswa = c.id_identitas_siswa
  										WHERE a.NISN = '$NISN'");

		foreach ($query as $row) {
			?>

			<div class="row">
				<div class="col-md-6 mb-4">
					Identitas Calon Siswa Baru: <br><br>
					<table>
						<tr>
							<td width="110px">NISN</td>
							<td width="20px">:</td>
							<td width="300px"><?= e($row['NISN']); ?></td>
						</tr>
						<tr>
							<td width="110px">Nama</td>
							<td width="20px">:</td>
							<td width="300px"><?= e($row['Nama_Peserta_Didik']); ?></td>
						</tr>
						<tr>
							<td width="110px">Tanggal Lahir</td>
							<td width="20px">:</td>
							<td width="300px"><?= e($row['Tanggal_Lahir']); ?></td>
						</tr>
						<tr>
							<td width="110px">Alamat</td>
							<td width="20px">:</td>
							<td width="300px"><?= e($row['Alamat_Tinggal']); ?></td>
						</tr>
					</table>
				</div>
				<div class="col-md-6">
					Identitas Orang Tua Calon Siswa Baru: <br><br>
					<table>
						<tr>
							<td width="100px">Nama Ayah</td>
							<td width="20px">:</td>
							<td width="300px"><?= e($row['Nama_Ayah']); ?></td>
						</tr>
						<tr>
							<td width="100px">Telepon Ayah</td>
							<td width="20px">:</td>
							<td width="300px"><?= e($row['Telepon_Ayah']); ?></td>
						</tr>
						<tr>
							<td width="100px">Nama Ibu</td>
							<td width="20px">:</td>
							<td width="300px"><?= e($row['Nama_Ibu']); ?></td>
						</tr>
						<tr>
							<td width="100px">Telepon Ibu</td>
							<td width="20px">:</td>
							<td width="300px"><?= e($row['Telepon_Ibu']); ?></td>
						</tr>
					</table>
				</div>
			</div>
			<br>
			<div class="container">
				<div class="row container">
					<div class="col-md-6" style="font-size: 30px; ">
						<?php if ($row['harga'] !== NULL) echo 'Rp ' . e(number_format((int) $row['harga'], 0, ',', '.')); ?></div>
					<div class="col-md-6" style="font-size: 20px;">
						<p style="border-style: double; text-align: center; max-width: 280px; padding: 5px;">
							<?= e($row['status'] ?? 'Belum Lunas'); ?></p>
					</div>
				</div>
			</div>
		<?php } ?>
		<?php if (!mysqli_num_rows($query)): ?>
			<p style="text-align: center;">Data peserta tidak ditemukan.</p>
		<?php endif; ?>
		<p class="layar" style="text-align: center; margin: 24px 0;">
			<button type="button" class="btn btn-primary" onclick="window.print()">Cetak atau simpan PDF</button>
		</p>
	</div>
</body>
<script>
	window.print();
</script>

</html>