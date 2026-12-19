<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Ubah berita | Panel SDN 1 Sumampir</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <link rel="shorcut icon" type="text/css" href="<?php echo base_url() . 'theme/images/tutwuri-192.png' ?>">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/bootstrap/css/bootstrap.min.css' ?>">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/font-awesome/css/font-awesome.min.css' ?>">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/plugins/select2/select2.min.css' ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/AdminLTE.min.css' ?>">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/skins/_all-skins.min.css' ?>">
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/panel.css'; ?>">


</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php
    $this->load->view('admin/v_header');
    ?>
    <!-- Left side column. contains the logo and sidebar -->
    <?php $this->load->view('admin/v_sidebar'); ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>Ubah berita</h1>
      </section>

      <!-- Main content -->
      <section class="content">

        <!-- SELECT2 EXAMPLE -->
        <div class="box box-default">
          <div class="box-header with-border">
            <h3 class="box-title">Judul</h3>
          </div>
          <?php
          $b = $data->row_array();
          ?>
          <form action="<?php echo base_url() . 'admin/tulisan/update_tulisan' ?>" method="post"
            enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

            <!-- /.box-header -->
            <div class="box-body">
              <div class="row">
                <div class="col-md-10">
                  <input type="hidden" name="kode" value="<?php echo html_escape($b['tulisan_id']); ?>">
                  <input type="text" name="xjudul" maxlength="100" aria-label="Judul berita" class="form-control" value="<?php echo html_escape($b['tulisan_judul']); ?>"
                    placeholder="Judul berita atau artikel" required />
                </div>
                <!-- /.col -->
                <div class="col-md-2">
                  <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-flat pull-right"><span class="fa fa-pencil"></span>Simpan</button>
                    <!-- /.form-group -->
                  </div>
                  <!-- /.col -->
                </div>
                <!-- /.row -->
              </div>
              <!-- /.box-body -->

            </div>
        </div>
        <!-- /.box -->

        <div class="row">
          <div class="col-md-8">

            <div class="box box-danger">
              <div class="box-header">
                <h3 class="box-title">Berita</h3>
              </div>
              <div class="box-body">

                <textarea id="ckeditor" name="xisi" required><?php echo html_escape($b['tulisan_isi']); ?></textarea>

              </div>
              <!-- /.box-body -->
            </div>
            <!-- /.box -->

          </div>
          <!-- /.col (left) -->
          <div class="col-md-4">
            <div class="box box-primary">
              <div class="box-header">
                <h3 class="box-title">Pengaturan Lainnya</h3>
              </div>
              <div class="box-body">

                <div class="form-group">
                  <label>Kategori</label>
                  <select class="form-control select2" name="xkategori" style="width: 100%;" required>
                    <option value="">-Pilih-</option>
                    <?php
                    foreach ($kat->result_array() as $i) {
                      $kategori_id = $i['kategori_id'];
                      $kategori_nama = $i['kategori_nama'];
                      if ($b['tulisan_kategori_id'] == $kategori_id)
                        echo "<option value='$kategori_id' selected>$kategori_nama</option>";
                      else
                        echo "<option value='$kategori_id'>$kategori_nama</option>";
                    } ?>

                  </select>
                </div>

                <div class="form-group">
                  <label>Gambar</label>
                  <input type="file" name="filefoto" accept=".jpg,.jpeg,.png,.gif" style="width: 100%;">
                </div>
                <!-- /.form group -->
                <div class="form-group">

                </div>

              </div>
              <!-- /.box-body -->
            </div>
            <!-- /.box -->
            </form>

            <!-- /.box -->
          </div>
          <!-- /.col (right) -->
        </div>
        <!-- /.row -->

      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">&copy; <?php echo date('Y'); ?> SD Negeri 1 Sumampir</footer>

  </div>
  <!-- ./wrapper -->

  <!-- jQuery 2.2.3 -->
  <script src="<?php echo base_url() . 'assets/plugins/jQuery/jquery-2.2.3.min.js' ?>"></script>
  <!-- Bootstrap 3.3.6 -->
  <script src="<?php echo base_url() . 'assets/bootstrap/js/bootstrap.min.js' ?>"></script>
  <!-- Select2 -->
  <script src="<?php echo base_url() . 'assets/plugins/select2/select2.full.min.js' ?>"></script>
  <!-- SlimScroll 1.3.0 -->
  <script src="<?php echo base_url() . 'assets/plugins/slimScroll/jquery.slimscroll.min.js' ?>"></script>
  <!-- FastClick -->
  <script src="<?php echo base_url() . 'assets/plugins/fastclick/fastclick.js' ?>"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo base_url() . 'assets/dist/js/app.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/ckeditor/ckeditor.js' ?>"></script>
  <!-- Page script -->

  <script>
    $(function () {
      // Replace the <textarea id="editor1"> with a CKEditor
      // instance, using default configuration.

      CKEDITOR.replace('ckeditor');


    });
  </script>

  <script>
    $(function () {
      //Initialize Select2 Elements
      $(".select2").select2();
    });
  </script>
</body>

</html>