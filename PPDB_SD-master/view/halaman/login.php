<?php require_once("../../config/session.php"); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk peserta | PPDB SD Negeri 1 Sumampir</title>
  <link rel="icon" href="../../assets/img/avatar/icone.png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap">
  <link rel="stylesheet" href="../../../theme/css/situs.css?v=<?= filemtime(__DIR__ . '/../../../theme/css/situs.css') ?>">
</head>

<body>
  <main class="tengah">
    <div>
      <img src="../../../theme/images/tutwuri-192.png" alt="" width="56" height="56">
      <h1>Masuk peserta</h1>
      <?php
      if (isset($_SESSION['alert'])) {
        echo $_SESSION['alert'];
        unset($_SESSION['alert']);
      }
      ?>
      <form class="isian" method="POST" action="../../controller/admin/daftar.php">
        <label>NISN <input type="text" name="nisn" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" title="NISN terdiri dari 10 angka" required autofocus></label>
        <label>Kode pendaftaran <input type="text" name="kode" maxlength="12" placeholder="ABCD-EFGH" autocomplete="off" autocapitalize="characters" spellcheck="false" required></label>
        <button type="submit" name="loginDataPeserta" class="tombol">Masuk</button>
      </form>
      <p class="aksi"><a href="daftarSiswa.php">Belum mendaftar? Isi formulir</a> <a href="index.php">Kembali</a></p>
    </div>
  </main>
</body>

</html>
