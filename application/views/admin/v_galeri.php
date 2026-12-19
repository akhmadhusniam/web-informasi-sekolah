<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Foto | Panel SDN 1 Sumampir</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <link rel="shorcut icon" type="text/css" href="<?php echo base_url() . 'theme/images/tutwuri-192.png' ?>">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/bootstrap/css/bootstrap.min.css' ?>">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/font-awesome/css/font-awesome.min.css' ?>">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/plugins/datatables/dataTables.bootstrap.css' ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/AdminLTE.min.css' ?>">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/skins/_all-skins.min.css' ?>">
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/panel.css'; ?>">
  <link rel="stylesheet" type="text/css"
    href="<?php echo base_url() . 'assets/plugins/toast/jquery.toast.min.css' ?>" />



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
        <h1>Foto</h1>
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-xs-12">
            <div class="box">

              <div class="box">
                <div class="box-header">
                  <a class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><span
                      class="fa fa-plus"></span> Tambah foto</a>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-striped">
                    <thead>
                      <tr>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Album</th>
                        <th>Penulis</th>
                        <th style="text-align:right;">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 0;
                      foreach ($data->result_array() as $i):
                        $no++;
                        $galeri_id = $i['galeri_id'];
                        $galeri_judul = $i['galeri_judul'];
                        $galeri_tanggal = $i['tanggal'];
                        $galeri_author = $i['galeri_author'];
                        $galeri_gambar = $i['galeri_gambar'];
                        $galeri_album_id = $i['galeri_album_id'];
                        $galeri_album_nama = $i['album_nama'];

                        ?>
                        <tr>
                          <td><img alt="" src="<?php echo base_url() . 'assets/images/' . $galeri_gambar; ?>"
                              style="width:80px;">
                          </td>
                          <td>
                            <?php echo html_escape($galeri_judul); ?>
                          </td>
                          <td>
                            <?php echo html_escape($galeri_tanggal); ?>
                          </td>
                          <td>
                            <?php echo html_escape($galeri_album_nama); ?>
                          </td>
                          <td>
                            <?php echo html_escape($galeri_author); ?>
                          </td>
                          <td style="text-align:right;">
                            <a class="btn" data-toggle="modal" data-target="#ModalEdit<?php echo html_escape($galeri_id); ?>"><span
                                class="fa fa-pencil"></span> Ubah</a>
                            <a class="btn" data-toggle="modal" data-target="#ModalHapus<?php echo html_escape($galeri_id); ?>"><span
                                class="fa fa-trash"></span> Hapus</a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">&copy; <?php echo date('Y'); ?> SD Negeri 1 Sumampir</footer>

  </div>
  <!-- ./wrapper -->

  <!--Modal Tambah Pengguna-->
  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span
                class="fa fa-close"></span></span></button>
          <h4 class="modal-title" id="myModalLabel">Tambah foto</h4>
        </div>
        <form class="form-horizontal" action="<?php echo base_url() . 'admin/galeri/simpan_galeri' ?>" method="post"
          enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
          <div class="modal-body">

            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Judul</label>
              <div class="col-sm-7">
                <input type="text" name="xjudul" maxlength="60" class="form-control" id="inputUserName" placeholder="Judul" required>
              </div>
            </div>

            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Album</label>
              <div class="col-sm-7">

                <select class="form-control" name="xalbum" style="width: 100%;" required>
                  <option value="">-Pilih-</option>
                  <?php
                  $no = 0;
                  foreach ($alb->result_array() as $a):
                    $no++;
                    $alb_id = $a['album_id'];
                    $alb_nama = $a['album_nama'];

                    ?>
                    <option value="<?php echo html_escape($alb_id); ?>">
                      <?php echo html_escape($alb_nama); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Foto</label>
              <div class="col-sm-7">
                <input type="file" name="filefoto" accept=".jpg,.jpeg,.png,.gif" required />
              </div>
            </div>


          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-flat" id="simpan">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!--Modal Edit Album-->
  <?php foreach ($data->result_array() as $i):
    $galeri_id = $i['galeri_id'];
    $galeri_judul = $i['galeri_judul'];
    $galeri_tanggal = $i['tanggal'];
    $galeri_author = $i['galeri_author'];
    $galeri_gambar = $i['galeri_gambar'];
    $galeri_album_id = $i['galeri_album_id'];
    $galeri_album_nama = $i['album_nama'];
    ?>

    <div class="modal fade" id="ModalEdit<?php echo html_escape($galeri_id); ?>" tabindex="-1" role="dialog"
      aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span
                  class="fa fa-close"></span></span></button>
            <h4 class="modal-title" id="myModalLabel">Ubah foto</h4>
          </div>
          <form class="form-horizontal" action="<?php echo base_url() . 'admin/galeri/update_galeri' ?>" method="post"
            enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            <div class="modal-body">
              <input type="hidden" name="kode" value="<?php echo html_escape($galeri_id); ?>" />
              <input type="hidden" value="<?php echo html_escape($galeri_gambar); ?>" name="gambar">
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Judul</label>
                <div class="col-sm-7">
                  <input type="text" name="xjudul" maxlength="60" class="form-control" value="<?php echo html_escape($galeri_judul); ?>"
                    id="inputUserName" placeholder="Judul" required>
                </div>
              </div>

              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Album</label>
                <div class="col-sm-7">

                  <select class="form-control" name="xalbum" style="width: 100%;" required>
                    <option value="">-Pilih-</option>
                    <?php
                    foreach ($alb->result_array() as $a) {
                      $alb_id = $a['album_id'];
                      $alb_nama = $a['album_nama'];
                      if ($galeri_album_id == $alb_id)
                        echo "<option value='$alb_id' selected>$alb_nama</option>";
                      else
                        echo "<option value='$alb_id'>$alb_nama</option>";
                    } ?>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Foto</label>
                <div class="col-sm-7">
                  <input type="file" name="filefoto" accept=".jpg,.jpeg,.png,.gif" />
                </div>
              </div>

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary btn-flat" id="simpan">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <!--Modal Edit Album-->

  <?php foreach ($data->result_array() as $i):
    $galeri_id = $i['galeri_id'];
    $galeri_judul = $i['galeri_judul'];
    $galeri_tanggal = $i['tanggal'];
    $galeri_author = $i['galeri_author'];
    $galeri_gambar = $i['galeri_gambar'];
    $galeri_album_id = $i['galeri_album_id'];
    $galeri_album_nama = $i['album_nama'];
    ?>
    <!--Modal Hapus Pengguna-->
    <div class="modal fade" id="ModalHapus<?php echo html_escape($galeri_id); ?>" tabindex="-1" role="dialog"
      aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span
                  class="fa fa-close"></span></span></button>
            <h4 class="modal-title" id="myModalLabel">Hapus foto</h4>
          </div>
          <form class="form-horizontal" action="<?php echo base_url() . 'admin/galeri/hapus_galeri' ?>" method="post"
            enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            <div class="modal-body">
              <input type="hidden" name="kode" value="<?php echo html_escape($galeri_id); ?>" />
              <input type="hidden" value="<?php echo html_escape($galeri_gambar); ?>" name="gambar">
              <input type="hidden" value="<?php echo html_escape($galeri_album_id); ?>" name="album">
              <p>Apakah Anda yakin mau menghapus Posting <b>
                  <?php echo html_escape($galeri_judul); ?>
                </b> ?</p>

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary btn-flat" id="simpan">Hapus</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>




  <!-- jQuery 2.2.3 -->
  <script src="<?php echo base_url() . 'assets/plugins/jQuery/jquery-2.2.3.min.js' ?>"></script>
  <!-- Bootstrap 3.3.6 -->
  <script src="<?php echo base_url() . 'assets/bootstrap/js/bootstrap.min.js' ?>"></script>
  <!-- DataTables -->
  <script src="<?php echo base_url() . 'assets/plugins/datatables/jquery.dataTables.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/plugins/datatables/dataTables.bootstrap.min.js' ?>"></script>
  <!-- SlimScroll -->
  <script src="<?php echo base_url() . 'assets/plugins/slimScroll/jquery.slimscroll.min.js' ?>"></script>
  <!-- FastClick -->
  <script src="<?php echo base_url() . 'assets/plugins/fastclick/fastclick.js' ?>"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo base_url() . 'assets/dist/js/app.min.js' ?>"></script>
  <script type="text/javascript" src="<?php echo base_url() . 'assets/plugins/toast/jquery.toast.min.js' ?>"></script>
  <!-- page script -->
  <script>
    $(function () {
      $("#example1").DataTable();
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false
      });
    });
  </script>
  <?php if ($this->session->flashdata('msg') == 'error'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Gagal',
        text: "Password dan Ulangi Password yang Anda masukan tidak sama.",
        showHideTransition: 'slide',
        icon: 'error',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#FF4859'
      });
    </script>

  <?php elseif ($this->session->flashdata('msg') == 'success'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Berhasil',
        text: "Foto berhasil disimpan.",
        showHideTransition: 'slide',
        icon: 'success',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#0B6B3F'
      });
    </script>
  <?php elseif ($this->session->flashdata('msg') == 'info'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Berhasil',
        text: "Foto berhasil diperbarui.",
        showHideTransition: 'slide',
        icon: 'info',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#00C9E6'
      });
    </script>
  <?php elseif ($this->session->flashdata('msg') == 'success-hapus'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Berhasil',
        text: "Foto berhasil dihapus.",
        showHideTransition: 'slide',
        icon: 'success',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#0B6B3F'
      });
    </script>
  <?php else: ?>

  <?php endif; ?>
</body>

</html>