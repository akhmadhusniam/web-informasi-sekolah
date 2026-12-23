<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda panel</title>
  <link rel="icon" href="<?php echo base_url() . 'theme/images/tutwuri-192.png'; ?>">
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/bootstrap/css/bootstrap.min.css'; ?>">
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/font-awesome/css/font-awesome.min.css'; ?>">
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/AdminLTE.min.css'; ?>">
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/skins/_all-skins.min.css'; ?>">
  <link rel="stylesheet" href="<?php echo aset('assets/dist/css/panel.css'); ?>">
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
    <?php $this->load->view('admin/v_header'); ?>
    <?php $this->load->view('admin/v_sidebar'); ?>
    <div class="content-wrapper">
      <section class="content-header">
        <h1>Mau mengerjakan apa?</h1>
      </section>
      <section class="content">
        <?php
        $sejak = function ($awalan, $tanggal, $kosong) { return $tanggal ? $awalan . tanggal_indo($tanggal) : $kosong; };
        $tugas = array(
          array('admin/pengumuman#tambah', 'Pasang pengumuman', $sejak('Terakhir ', $terakhir->pengumuman, 'Belum ada pengumuman')),
          array('admin/agenda#tambah', 'Tambah agenda', $sejak('Kegiatan berikutnya ', $terakhir->agenda, 'Tidak ada kegiatan mendatang')),
          array('admin/tulisan/add_tulisan', 'Tulis berita', $sejak('Terakhir ', $terakhir->berita, 'Belum ada berita')),
          array('admin/galeri#tambah', 'Unggah foto', $sejak('Terakhir ', $terakhir->foto, 'Belum ada foto')),
          array('admin/files#tambah', 'Unggah berkas', $sejak('Terakhir ', $terakhir->berkas, 'Belum ada berkas')),
        ); ?>
        <ul class="tugas">
          <?php foreach ($tugas as $t): ?>
            <li><a href="<?php echo base_url() . $t[0]; ?>"><strong><?php echo $t[1]; ?></strong> <span><?php echo $t[2]; ?></span></a></li>
          <?php endforeach; ?>
        </ul>

        <div class="row">
          <div class="col-md-5">
            <h2>Pesan belum dibaca</h2>
            <?php foreach ($pesan->result() as $p): ?>
              <a class="pesan" href="<?php echo base_url() . 'admin/inbox'; ?>"><strong><?php echo $p->inbox_nama; ?></strong> <small><?php echo tanggal_indo($p->inbox_tanggal); ?></small><br><?php echo cuplikan($p->inbox_pesan, 16); ?></a>
            <?php endforeach; ?>
            <?php if (!$pesan->num_rows()): ?><p>Semua pesan sudah dibaca.</p><?php endif; ?>
          </div>
          <div class="col-md-7">
            <h2>Pengunjung bulan ini</h2>
            <?php if ($visitor): ?>
              <canvas id="canvas" height="120" role="img" aria-label="Grafik jumlah pengunjung per tanggal"></canvas>
            <?php else: ?>
              <p>Belum ada pengunjung bulan ini.</p>
            <?php endif; ?>
          </div>
        </div>
      </section>
    </div>
    <footer class="main-footer">&copy; <?php echo date('Y'); ?> SD Negeri 1 Sumampir</footer>
  </div>

  <script src="<?php echo base_url() . 'assets/plugins/jQuery/jquery-2.2.3.min.js'; ?>"></script>
  <script src="<?php echo base_url() . 'assets/bootstrap/js/bootstrap.min.js'; ?>"></script>
  <script src="<?php echo base_url() . 'assets/plugins/slimScroll/jquery.slimscroll.min.js'; ?>"></script>
  <script src="<?php echo base_url() . 'assets/dist/js/app.min.js'; ?>"></script>
  <?php if ($visitor): ?>
    <script src="<?php echo base_url() . 'assets/plugins/chartjs/Chart.min.js'; ?>"></script>
    <script>
      var warna = getComputedStyle(document.documentElement);
      new Chart(document.getElementById('canvas').getContext('2d')).Bar({
        labels: <?php echo json_encode(array_column($visitor, 'tgl')); ?>,
        datasets: [{
          fillColor: warna.getPropertyValue('--hijau').trim(),
          highlightFill: warna.getPropertyValue('--tinta').trim(),
          data: <?php echo json_encode(array_map('intval', array_column($visitor, 'jumlah'))); ?>
        }]
      }, { responsive: true, barShowStroke: false, scaleBeginAtZero: true, scaleShowVerticalLines: false, scaleGridLineColor: warna.getPropertyValue('--garis').trim(), scaleFontFamily: '"Plus Jakarta Sans", sans-serif', tooltipTemplate: 'Tanggal <%= label %>: <%= value %> pengunjung' });
    </script>
  <?php endif; ?>
</body>

</html>
