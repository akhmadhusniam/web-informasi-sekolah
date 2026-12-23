<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk panel | SD Negeri 1 Sumampir</title>
  <link rel="icon" href="<?php echo base_url() . 'theme/images/tutwuri-192.png'; ?>">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap">
  <link rel="stylesheet" href="<?php echo aset('theme/css/situs.css'); ?>">
</head>

<body>
  <main class="tengah">
      <div>
        <img src="<?php echo base_url() . 'theme/images/tutwuri-192.png'; ?>" alt="" width="56" height="56">
        <h1>Masuk ke panel sekolah</h1>
        <?php echo $this->session->flashdata('msg'); ?>
        <form class="isian" action="<?php echo site_url() . 'admin/login/auth'; ?>" method="post">
          <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
          <label>Nama pengguna <input type="text" name="username" autocomplete="username" autocapitalize="none" required></label>
          <label>Kata sandi <input type="password" name="password" autocomplete="current-password" required></label>
          <button class="tombol" type="submit">Masuk</button>
        </form>
        <p class="aksi"><a href="<?php echo base_url(); ?>">Kembali ke situs</a></p>
      </div>
  </main>
</body>

</html>
