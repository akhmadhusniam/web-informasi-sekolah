<?php require_once("../../config/session.php"); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Login &mdash; PPDB</title>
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
  <!-- <script src="../../assets/bootstrap-4/js/popper.min.js"></script> -->
  <script src="../../assets/bootstrap-4/js/bootstrap.min.js"></script>
  <!-- <script src="../../assets/bootstrap-4/js/jquery.nicescroll.min.js"></script> -->
  <!-- <script src="../../assets/bootstrap-4/js/moment.min.js"></script> -->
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
    <section class="section">
      <div class="d-flex flex-wrap align-items-stretch">
        <div class="col-lg-4 col-md-6 col-12 order-lg-1 min-vh-100 order-2 bg-white">
          <div class="p-4 m-3">
            <img src="../../assets/img/avatar/icone.png" alt="logo" width="80">
            <h4 class="text-dark font-weight-normal">Selamat datang di <span class="font-weight-bold">PPDB</span></h4>
            <p class="text-muted">Sebelum Anda memulai, Anda harus masuk atau mendaftar jika Anda belum memiliki akun.
            </p>
            <?php
            if (isset($_SESSION['alert'])) {
              echo $_SESSION['alert'];
              unset($_SESSION['alert']);
            }
            ?>
            <form method="POST" action="../../controller/admin/daftar.php" class="needs-validation" novalidate="">
              <div class="form-group">
                <label for="nisn">NISN</label>
                <input id="nisn" type="number" class="form-control" name="nisn" tabindex="1" required autofocus>
                <div class="invalid-feedback">
                  Masukkan NISN anda!
                </div>
              </div>

              <div class="form-group">
                <div class="d-block">
                  <label for="kode" class="control-label">Kode Pendaftaran</label>
                </div>
                <input id="kode" type="text" class="form-control" name="kode" tabindex="2" required autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="ABCD-EFGH" maxlength="12">
                <div class="invalid-feedback">
                  Masukkan kode pendaftaran dari saat mendaftar.
                </div>
              </div>

              <div class="form-group text-right">
                <a href="index.php" class="float-left mt-3">
                  <i class="fa fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" name="loginDataPeserta" class="btn btn-primary btn-lg btn-icon icon-right"
                  tabindex="4">
                  Login
                </button>
              </div>

              <div class="mt-5 text-center">
                Belum punya akun? <a href="daftarSiswa.php">Daftar</a>
              </div>
            </form>

            <div class="text-center mt-5 text-small">
              <a href="../../../">SD Negeri 1 Sumampir</a>
            </div>
          </div>
        </div>
        <div
          class="col-lg-8 d-none d-lg-block order-lg-2 min-vh-100 background-walk-y position-relative overlay-gradient-bottom"
          data-background="../../assets/img/unsplash/login-bg.jpg">
          <div class="absolute-bottom-left index-2">
            <div class="text-light p-5 pb-2">
              <div class="mb-5 pb-3">
                <h1 class="mb-2 display-4 font-weight-bold"></h1>
                <h5 class="font-weight-normal text-muted-transparent"></h5>
              </div>
              <a class="text-light bb" target="_blank" href="https://unsplash.com/photos/a8lTjWJJgLA">
              </a><a class="text-light bb" target="_blank" href="https://unsplash.com"></a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

</body>

</html>