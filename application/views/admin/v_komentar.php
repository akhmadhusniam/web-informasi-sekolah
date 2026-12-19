<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Komentar | Panel SDN 1 Sumampir</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <link rel="shorcut icon" type="text/css" href="<?php echo base_url() . 'theme/images/tutwuri.png' ?>">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/bootstrap/css/bootstrap.min.css' ?>">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/font-awesome/css/font-awesome.min.css' ?>">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/plugins/datatables/dataTables.bootstrap.css' ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/AdminLTE.min.css' ?>">
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/plugins/timepicker/bootstrap-timepicker.min.css' ?>">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/plugins/datepicker/datepicker3.css' ?>">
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
        <h1>Komentar</h1>
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-xs-12">
            <div class="box">

              <div class="box">
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-striped">
                    <thead>
                      <tr>
                        <th>Nama</th>
                        <th>Komentar</th>
                        <th>Tanggapan Untuk</th>
                        <th>Dikirimkan Pada</th>
                        <th style="text-align:right;">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      foreach ($data->result() as $row): ?>
                        <tr>
                          <td>
                            <?php echo $row->komentar_nama; ?>
                          </td>
                          <td>
                            <?php echo $row->komentar_isi; ?>
                          </td>
                          <td><a href="<?php echo site_url('artikel/' . $row->tulisan_slug); ?>" target="_blank">
                              <?php echo $row->tulisan_judul; ?>
                            </a></td>
                          <td>
                            <?php echo date("d M Y H:i", strtotime($row->komentar_tanggal)); ?>
                          </td>
                          <td style="text-align:right;">
                            <?php if ($row->komentar_status == '1' && $row->komentar_parent == '0'): ?>
                              <a class="btn btn-reply" href="javascript:void(0);" data-id="<?php echo $row->komentar_id; ?>"
                                data-post_id="<?php echo $row->komentar_tulisan_id; ?>" title="Balas"><span
                                  class="fa fa-reply"></span></a>
                              <a class="btn btn-hapus" href="javascript:void(0);" data-id="<?php echo $row->komentar_id; ?>"
                                title="Hapus"><span class="fa fa-trash"></span> Hapus</a>
                            <?php elseif ($row->komentar_status == '1'): ?>
                              <a class="btn btn-hapus" href="javascript:void(0);" data-id="<?php echo $row->komentar_id; ?>"
                                title="Hapus"><span class="fa fa-trash"></span> Hapus</a>
                            <?php else: ?>
                              <form action="<?php echo site_url('admin/komentar/publish'); ?>" method="post" style="display:inline"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"><input type="hidden" name="kode" value="<?php echo $row->komentar_id; ?>"><button type="submit" class="btn btn-link" title="Publish"><span class="fa fa-send"></span></button></form>
                              <a class="btn btn-hapus" href="javascript:void(0);" data-id="<?php echo $row->komentar_id; ?>"
                                title="Hapus"><span class="fa fa-trash"></span> Hapus</a>
                            <?php endif; ?>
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




  <div class="modal fade" id="ModalHapus" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span
                class="fa fa-close"></span></span></button>
          <h4 class="modal-title" id="myModalLabel">Hapus komentar</h4>
        </div>
        <form class="form-horizontal" action="<?php echo base_url() . 'admin/komentar/hapus' ?>" method="post"
          enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
          <div class="modal-body">
            <input type="hidden" name="kode" value="" />
            <p>Apakah Anda yakin mau menghapus komentar ini?</p>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-flat" id="simpan">Hapus</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!--Modal Relpy-->
  <div class="modal fade" id="ModalReply" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span
                class="fa fa-close"></span></span></button>
          <h4 class="modal-title" id="myModalLabel">Balas</h4>
        </div>
        <form class="form-horizontal" action="<?php echo base_url() . 'admin/komentar/reply' ?>" method="post"
          enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
          <div class="modal-body">
            <input type="hidden" name="komenid" value="" />
            <input type="hidden" name="postid" value="" />
            <textarea name="komentar" class="form-control" rows="8" cols="80" required></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-flat" id="simpan">Balas</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- jQuery 2.2.3 -->
  <script src="<?php echo base_url() . 'assets/plugins/jQuery/jquery-2.2.3.min.js' ?>"></script>
  <!-- Bootstrap 3.3.6 -->
  <script src="<?php echo base_url() . 'assets/bootstrap/js/bootstrap.min.js' ?>"></script>
  <!-- DataTables -->
  <script src="<?php echo base_url() . 'assets/plugins/datatables/jquery.dataTables.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/plugins/datatables/dataTables.bootstrap.min.js' ?>"></script>
  <!-- SlimScroll -->
  <script src="<?php echo base_url() . 'assets/plugins/slimScroll/jquery.slimscroll.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/plugins/datepicker/bootstrap-datepicker.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/plugins/timepicker/bootstrap-timepicker.min.js' ?>"></script>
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

      $('#datepicker').datepicker({
        autoclose: true,
        format: 'yyyy-mm-dd'
      });
      $('#datepicker2').datepicker({
        autoclose: true,
        format: 'yyyy-mm-dd'
      });
      $('.datepicker3').datepicker({
        autoclose: true,
        format: 'yyyy-mm-dd'
      });
      $('.datepicker4').datepicker({
        autoclose: true,
        format: 'yyyy-mm-dd'
      });
      $(".timepicker").timepicker({
        showInputs: true
      });

      $('#example1').on('click', '.btn-reply', function () {
        var komentar_id = $(this).data('id');
        var post_id = $(this).data('post_id');
        $('#ModalReply').modal('show');
        $('[name="komenid"]').val(komentar_id);
        $('[name="postid"]').val(post_id);
      });

      $('#example1').on('click', '.btn-hapus', function () {
        var komentar_id = $(this).data('id');
        $('#ModalHapus').modal('show');
        $('[name="kode"]').val(komentar_id);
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

  <?php elseif ($this->session->flashdata('msg') == 'info'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Berhasil',
        text: "Komentar berhasil dibalas.",
        showHideTransition: 'slide',
        icon: 'info',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#00C9E6'
      });
    </script>
  <?php elseif ($this->session->flashdata('msg') == 'success'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Berhasil',
        text: "Komentar berhasil ditampilkan.",
        showHideTransition: 'slide',
        icon: 'success',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#7EC857'
      });
    </script>
  <?php elseif ($this->session->flashdata('msg') == 'success-hapus'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Berhasil',
        text: "Komentar berhasil dihapus.",
        showHideTransition: 'slide',
        icon: 'success',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#7EC857'
      });
    </script>
  <?php else: ?>

  <?php endif; ?>
</body>

</html>