<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Agenda | Panel SDN 1 Sumampir</title>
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
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/plugins/datepicker/datepicker3.css' ?>">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/skins/_all-skins.min.css' ?>">
  <link rel="stylesheet" href="<?php echo aset('assets/dist/css/panel.css'); ?>">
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
        <h1>Agenda</h1>
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-xs-12">
            <div class="box">

              <div class="box">
                <div class="box-header">
                  <a class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><span
                      class="fa fa-plus"></span> Tambah agenda</a>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-striped">
                    <thead>
                      <tr>
                        <th>Ditulis</th>
                        <th>Agenda</th>
                        <th>Tanggal</th>
                        <th>Tempat</th>
                        <th>Waktu</th>
                        <th>Penulis</th>
                        <th style="text-align:right;">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 0;
                      foreach ($data->result_array() as $i):
                        $no++;
                        $agenda_id = $i['agenda_id'];
                        $agenda_nama = $i['agenda_nama'];
                        $agenda_deskripsi = $i['agenda_deskripsi'];
                        $agenda_mulai = $i['agenda_mulai'];
                        $agenda_selesai = $i['agenda_selesai'];
                        $agenda_tempat = $i['agenda_tempat'];
                        $agenda_waktu = $i['agenda_waktu'];
                        $agenda_keterangan = $i['agenda_keterangan'];
                        $agenda_author = $i['agenda_author'];
                        $tanggal = $i['tanggal'];

                        ?>
                        <tr>
                          <td>
                            <?php echo html_escape($tanggal); ?>
                          </td>
                          <td>
                            <?php echo html_escape($agenda_nama); ?>
                          </td>
                          <td data-order="<?php echo html_escape($agenda_mulai); ?>">
                            <?php echo rentang_indo($agenda_mulai, $agenda_selesai); ?>
                          </td>
                          <td>
                            <?php echo html_escape($agenda_tempat); ?>
                          </td>
                          <td>
                            <?php echo html_escape($agenda_waktu); ?>
                          </td>
                          <td>
                            <?php echo html_escape($agenda_author); ?>
                          </td>
                          <td style="text-align:right;">
                            <a class="btn" data-toggle="modal" data-target="#ModalEdit<?php echo html_escape($agenda_id); ?>"><span
                                class="fa fa-pencil"></span> Ubah</a>
                            <a class="btn" data-toggle="modal" data-target="#ModalHapus<?php echo html_escape($agenda_id); ?>"><span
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
          <h4 class="modal-title" id="myModalLabel">Tambah agenda</h4>
        </div>
        <form class="form-horizontal" action="<?php echo base_url() . 'admin/agenda/simpan_agenda' ?>" method="post"
          enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
          <div class="modal-body">

            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Nama Agenda</label>
              <div class="col-sm-7">
                <input type="text" name="xnama_agenda" maxlength="200" class="form-control" id="inputUserName" placeholder="Nama Agenda"
                  required>
              </div>
            </div>
            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Deskripsi</label>
              <div class="col-sm-7">
                <textarea class="form-control" rows="3" name="xdeskripsi" placeholder="Deskripsi ..."
                  required></textarea>
              </div>
            </div>

            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Mulai</label>
              <div class="col-sm-7">
                <div class="input-group date">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>
                  <input type="text" name="xmulai" class="form-control pull-right" id="datepicker" required>
                </div>
              </div>
              <!-- /.input group -->
            </div>
            <!-- /.form group -->

            <!-- Date range -->
            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Selesai</label>
              <div class="col-sm-7">
                <div class="input-group date">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>
                  <input type="text" name="xselesai" class="form-control pull-right" id="datepicker2" placeholder="Kosongkan bila hanya sehari">
                </div>
              </div>
              <!-- /.input group -->
            </div>
            <!-- /.form group -->
            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Tempat</label>
              <div class="col-sm-7">
                <input type="text" name="xtempat" maxlength="90" class="form-control" id="inputUserName" placeholder="Tempat" required>
              </div>
            </div>
            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Waktu</label>
              <div class="col-sm-7">
                <input type="text" name="xwaktu" maxlength="30" class="form-control" id="inputUserName"
                  placeholder="Contoh: 10.30-11.00 WIB" required>
              </div>
            </div>

            <div class="form-group">
              <label for="inputUserName" class="col-sm-4 control-label">Keterangan</label>
              <div class="col-sm-7">
                <textarea class="form-control" name="xketerangan" maxlength="200" rows="2" placeholder="Keterangan ..."></textarea>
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


  <?php foreach ($data->result_array() as $i):
    $agenda_id = $i['agenda_id'];
    $agenda_nama = $i['agenda_nama'];
    $agenda_deskripsi = $i['agenda_deskripsi'];
    $agenda_mulai = $i['agenda_mulai'];
    $agenda_selesai = $i['agenda_selesai'];
    $agenda_tempat = $i['agenda_tempat'];
    $agenda_waktu = $i['agenda_waktu'];
    $agenda_keterangan = $i['agenda_keterangan'];
    $agenda_author = $i['agenda_author'];
    $tangal = $i['tanggal'];
    ?>
    <!--Modal Edit Pengguna-->
    <div class="modal fade" id="ModalEdit<?php echo html_escape($agenda_id); ?>" tabindex="-1" role="dialog"
      aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span
                  class="fa fa-close"></span></span></button>
            <h4 class="modal-title" id="myModalLabel">Ubah agenda</h4>
          </div>
          <form class="form-horizontal" action="<?php echo base_url() . 'admin/agenda/update_agenda' ?>" method="post"
            enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            <div class="modal-body">

              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Nama Agenda</label>
                <div class="col-sm-7">
                  <input type="hidden" name="kode" value="<?php echo html_escape($agenda_id); ?>">
                  <input type="text" name="xnama_agenda" maxlength="200" class="form-control" value="<?php echo html_escape($agenda_nama); ?>"
                    id="inputUserName" placeholder="Nama Agenda" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Deskripsi</label>
                <div class="col-sm-7">
                  <textarea class="form-control" rows="3" name="xdeskripsi" placeholder="Deskripsi ..."
                    required><?php echo html_escape($agenda_deskripsi); ?></textarea>
                </div>
              </div>

              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Mulai</label>
                <div class="col-sm-7">
                  <div class="input-group date">
                    <div class="input-group-addon">
                      <i class="fa fa-calendar"></i>
                    </div>
                    <input type="text" name="xmulai" value="<?php echo html_escape($agenda_mulai); ?>"
                      class="form-control pull-right datepicker3" required>
                  </div>
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->

              <!-- Date range -->
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Selesai</label>
                <div class="col-sm-7">
                  <div class="input-group date">
                    <div class="input-group-addon">
                      <i class="fa fa-calendar"></i>
                    </div>
                    <input type="text" name="xselesai" value="<?php echo html_escape($agenda_selesai); ?>"
                      class="form-control pull-right datepicker4" placeholder="Kosongkan bila hanya sehari">
                  </div>
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Tempat</label>
                <div class="col-sm-7">
                  <input type="text" name="xtempat" maxlength="90" class="form-control" value="<?php echo html_escape($agenda_tempat); ?>"
                    id="inputUserName" placeholder="Tempat" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Waktu</label>
                <div class="col-sm-7">
                  <input type="text" name="xwaktu" maxlength="30" class="form-control" value="<?php echo html_escape($agenda_waktu); ?>"
                    id="inputUserName" placeholder="Contoh: 10.30-11.00 WIB" required>
                </div>
              </div>

              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Keterangan</label>
                <div class="col-sm-7">
                  <textarea class="form-control" name="xketerangan" maxlength="200" rows="2"
                    placeholder="Keterangan ..."><?php echo html_escape($agenda_keterangan); ?></textarea>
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

  <?php foreach ($data->result_array() as $i):
    $agenda_id = $i['agenda_id'];
    $agenda_nama = $i['agenda_nama'];
    $agenda_deskripsi = $i['agenda_deskripsi'];
    $agenda_mulai = $i['agenda_mulai'];
    $agenda_selesai = $i['agenda_selesai'];
    $agenda_tempat = $i['agenda_tempat'];
    $agenda_waktu = $i['agenda_waktu'];
    $agenda_keterangan = $i['agenda_keterangan'];
    $agenda_author = $i['agenda_author'];
    $tangal = $i['tanggal'];
    ?>
    <!--Modal Hapus Pengguna-->
    <div class="modal fade" id="ModalHapus<?php echo html_escape($agenda_id); ?>" tabindex="-1" role="dialog"
      aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span
                  class="fa fa-close"></span></span></button>
            <h4 class="modal-title" id="myModalLabel">Hapus agenda</h4>
          </div>
          <form class="form-horizontal" action="<?php echo base_url() . 'admin/agenda/hapus_agenda' ?>" method="post"
            enctype="multipart/form-data"><input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            <div class="modal-body">
              <input type="hidden" name="kode" value="<?php echo html_escape($agenda_id); ?>" />
              <p>Apakah Anda yakin mau menghapus Pengguna <b>
                  <?php echo html_escape($agenda_nama); ?>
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
  <script src="<?php echo base_url() . 'assets/plugins/datepicker/bootstrap-datepicker.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/plugins/datepicker/locales/bootstrap-datepicker.id.js' ?>"></script>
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
        language: 'id',
        format: 'yyyy-mm-dd'
      });
      $('#datepicker2').datepicker({
        autoclose: true,
        language: 'id',
        format: 'yyyy-mm-dd'
      });
      $('.datepicker3').datepicker({
        autoclose: true,
        language: 'id',
        format: 'yyyy-mm-dd'
      });
      $('.datepicker4').datepicker({
        autoclose: true,
        language: 'id',
        format: 'yyyy-mm-dd'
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
        text: "Agenda berhasil disimpan.",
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
        text: "Agenda berhasil diperbarui.",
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
        text: "Agenda berhasil dihapus.",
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