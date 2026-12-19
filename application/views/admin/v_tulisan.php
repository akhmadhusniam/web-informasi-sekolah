<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Berita | Panel SDN 1 Sumampir</title>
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

  <?php
  function limit_words($string, $word_limit)
  {
    $words = explode(" ", $string);
    return implode(" ", array_splice($words, 0, $word_limit));
  }

  ?>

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
        <h1>Berita</h1>
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-xs-12">
            <div class="box">

              <div class="box">
                <div class="box-header">
                  <a class="btn btn-success btn-flat"
                    href="<?php echo base_url() . 'admin/tulisan/add_tulisan' ?>"><span class="fa fa-plus"></span> Tulis
                    berita</a>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-striped">
                    <thead>
                      <tr>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Penulis</th>
                        <th>Baca</th>
                        <th>Kategori</th>
                        <th style="text-align:right;">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 0;
                      foreach ($data->result_array() as $i):
                        $no++;
                        $tulisan_id = $i['tulisan_id'];
                        $tulisan_judul = $i['tulisan_judul'];
                        $tulisan_isi = $i['tulisan_isi'];
                        $tulisan_tanggal = $i['tanggal'];
                        $tulisan_author = $i['tulisan_author'];
                        $tulisan_gambar = $i['tulisan_gambar'];
                        $tulisan_views = $i['tulisan_views'];
                        $kategori_id = $i['tulisan_kategori_id'];
                        $kategori_nama = $i['tulisan_kategori_nama'];

                        ?>
                        <tr>
                          <td><img alt="" src="<?php echo base_url() . 'assets/images/' . $tulisan_gambar; ?>"
                              style="width:90px;">
                          </td>
                          <td>
                            <?php echo html_escape($tulisan_judul); ?>
                          </td>

                          <td>
                            <?php echo html_escape($tulisan_tanggal); ?>
                          </td>
                          <td>
                            <?php echo html_escape($tulisan_author); ?>
                          </td>
                          <td>
                            <?php echo html_escape($tulisan_views); ?>
                          </td>
                          <td>
                            <?php echo html_escape($kategori_nama); ?>
                          </td>
                          <td style="text-align:right;">
                            <a class="btn"
                              href="<?php echo base_url() . 'admin/tulisan/get_edit/' . $tulisan_id; ?>"><span
                                class="fa fa-pencil"></span> Ubah</a>
                            <a class="btn" data-toggle="modal" data-target="#ModalHapus<?php echo html_escape($tulisan_id); ?>"><span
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



  <?php foreach ($data->result_array() as $i):
    $tulisan_id = $i['tulisan_id'];
    $tulisan_judul = $i['tulisan_judul'];
    $tulisan_gambar = $i['tulisan_gambar'];
    ?>
    <!--Modal Hapus Pengguna-->
    <div class="modal fade" id="ModalHapus<?php echo html_escape($tulisan_id); ?>" tabindex="-1" role="dialog"
      aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span
                  class="fa fa-close"></span></span></button>
            <h4 class="modal-title" id="myModalLabel">Hapus berita</h4>
          </div>
          <form class="form-horizontal" action="<?php echo base_url() . 'admin/tulisan/hapus_tulisan' ?>" method="post"
            enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            <div class="modal-body">
              <input type="hidden" name="kode" value="<?php echo html_escape($tulisan_id); ?>" />
              <input type="hidden" value="<?php echo html_escape($tulisan_gambar); ?>" name="gambar">
              <p>Apakah Anda yakin mau menghapus Posting <b>
                  <?php echo html_escape($tulisan_judul); ?>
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
        text: "Berita berhasil disimpan.",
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
        text: "Berita berhasil diperbarui.",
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
        text: "Berita berhasil dihapus.",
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