<?php
require_once("../../config/session.php");
if (isset($_SESSION['idne'])) {
  header('Location: ../../view/home/index.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk petugas | PPDB SD Negeri 1 Sumampir</title>
  <link rel="icon" href="../../assets/img/avatar/icone.png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap">
  <link rel="stylesheet" href="../../../theme/css/situs.css?v=<?= filemtime(__DIR__ . '/../../../theme/css/situs.css') ?>">
</head>

<body>
  <main class="tengah">
    <div>
      <img src="../../../theme/images/tutwuri-192.png" alt="" width="56" height="56">
      <h1>Masuk petugas</h1>
      <?php
      if (isset($_SESSION['alert'])) {
        echo $_SESSION['alert'];
        unset($_SESSION['alert']);
      }
      ?>
      <form class="isian" method="POST" action="../../controller/admin/login.php">
        <label>Nama pengguna <input type="text" name="username" autocomplete="username" autocapitalize="none" required autofocus></label>
        <label>Kata sandi <input type="password" name="password" autocomplete="current-password" required></label>
        <button type="submit" name="loginData" class="tombol">Masuk</button>
      </form>
      <p class="aksi"><a href="../halaman">Kembali</a></p>
    </div>
  </main>
</body>

</html>
