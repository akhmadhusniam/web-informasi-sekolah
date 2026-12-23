<?php
// Menu samping semua halaman panel: satu ketukan untuk setiap tugas
$kini = $this->uri->segment(2);
$pesan_baru = $this->db->where('inbox_status', '1')->count_all_results('tbl_inbox');
$menu = array(
	'Utama' => array('dashboard' => array('Beranda', 'home'), 'inbox' => array('Pesan masuk', 'envelope')),
	'Kabar' => array('pengumuman' => array('Pengumuman', 'bullhorn'), 'agenda' => array('Agenda', 'calendar'), 'tulisan' => array('Berita', 'newspaper-o'), 'kategori' => array('Kategori berita', 'tag')),
	'Isi sekolah' => array('galeri' => array('Foto', 'picture-o'), 'album' => array('Album foto', 'clone'), 'files' => array('Unduhan', 'download'), 'guru' => array('Guru', 'graduation-cap'), 'prestasi' => array('Prestasi', 'trophy')),
	'Akun' => array('pengguna' => array('Pengguna', 'users')),
);
?>
<aside class="main-sidebar">
  <section class="sidebar">
    <ul class="sidebar-menu">
      <?php foreach ($menu as $kelompok => $isi): ?>
        <li class="header"><?php echo $kelompok; ?></li>
        <?php foreach ($isi as $url => $m): ?>
          <li<?php echo $kini === $url ? ' class="active"' : ''; ?>>
            <a href="<?php echo base_url() . 'admin/' . $url; ?>">
              <i class="fa fa-<?php echo $m[1]; ?>"></i> <span><?php echo $m[0]; ?></span>
              <?php if ($url === 'inbox' && $pesan_baru): ?>
                <span class="pull-right-container"><small class="label pull-right"><?php echo $pesan_baru; ?></small></span>
              <?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      <?php endforeach; ?>
      <li>
        <a href="<?php echo base_url() . 'admin/login/logout'; ?>">
          <i class="fa fa-sign-out"></i> <span>Keluar</span>
        </a>
      </li>
    </ul>
  </section>
</aside>
<script>
  // dipasang sebelum skrip halaman, jadi berjalan lebih dulu daripada DataTable() di halaman
  document.addEventListener('DOMContentLoaded', function () {
    if ($.fn.dataTable) $.extend(true, $.fn.dataTable.defaults, { aaSorting: [], oLanguage: {
      sSearch: 'Cari:', sLengthMenu: 'Tampilkan _MENU_ baris', sInfo: '_START_ sampai _END_ dari _TOTAL_', sInfoEmpty: '', sInfoFiltered: '(disaring dari _MAX_)',
      sEmptyTable: 'Belum ada data.', sZeroRecords: 'Tidak ada yang cocok.', oPaginate: { sPrevious: 'Sebelumnya', sNext: 'Berikutnya' }
    }});
  });
  // formulir tambah/ubah di template memakai id yang sama; tautkan tiap label ke isiannya sendiri
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.form-group > label').forEach(function (label, n) {
      var isian = label.parentNode.querySelector('input:not([type=hidden]), select, textarea');
      if (!isian) return;
      if (isian.type === 'radio') { label.removeAttribute('for'); return; }
      if (!isian.id || document.getElementById(isian.id) !== isian) isian.id = 'isian' + n;
      label.htmlFor = isian.id;
    });
  });
  <?php $gagal = $this->session->flashdata('gagal');
  if ($this->session->flashdata('msg') === 'warning') $gagal = 'Data belum tersimpan karena berkas ditolak: jenisnya tidak didukung atau terlalu besar. Pakai ' . ($kini === 'files' ? 'PDF, Word, PowerPoint, atau ZIP' : 'foto JPG, PNG, atau GIF') . '.';
  if ($gagal): ?>
  document.addEventListener('DOMContentLoaded', function () {
    $.toast({ heading: 'Gagal', text: <?php echo json_encode($gagal, JSON_HEX_TAG); ?>, icon: 'error', hideAfter: false, position: 'bottom-right', bgColor: '#B3261E' });
  });
  <?php endif; ?>
  // tautan dari Beranda: admin/agenda#tambah langsung membuka formulir
  addEventListener('load', function () { if (location.hash === '#tambah') $('#myModal').modal('show'); });
</script>
