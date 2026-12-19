<?php if ($this->session->userdata('akses') != '1'): // hanya menyembunyikan menu; akses ditolak di controller Pengguna ?>
  <style>.sidebar-menu a[href$="admin/pengguna"]{display:none}</style>
<?php endif; ?>
<?php $saya = $this->db->get_where('tbl_pengguna', array('pengguna_id' => $this->session->userdata('idadmin')))->row_array(); ?>
<header class="main-header">
  <a href="<?php echo base_url() . 'admin/dashboard'; ?>" class="logo">
    <span class="logo-mini"><img src="<?php echo base_url() . 'theme/images/tutwuri-192.png'; ?>" alt="Beranda" width="32" height="32"></span>
    <span class="logo-lg">SDN 1 Sumampir</span>
  </a>
  <nav class="navbar navbar-static-top">
    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button"><span class="sr-only">Buka atau tutup menu</span></a>
    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">
        <li class="hidden-xs"><p class="navbar-text"><?php echo html_escape($saya['pengguna_nama']); ?> (<?php echo $saya['pengguna_level'] == '1' ? 'Administrator' : 'Penulis'; ?>)</p></li>
        <li><a href="<?php echo base_url(); ?>" target="_blank">Lihat situs</a></li>
      </ul>
    </div>
  </nav>
</header>
