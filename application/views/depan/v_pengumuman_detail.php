<?php $this->load->view('depan/_atas', array('judul' => $row->pengumuman_judul, 'bagian' => 'Kabar', 'tanpa_kop' => TRUE, 'ringkasan' => cuplikan($row->pengumuman_deskripsi, 28))); ?>

<article class="wadah"><div class="artikel">
        <p class="meta"><?php echo tanggal_indo($row->pengumuman_tanggal); ?> &middot; Pengumuman</p>
        <h1><?php echo html_escape($row->pengumuman_judul); ?></h1>
        <div class="teks"><p><?php echo paragraf($row->pengumuman_deskripsi); ?></p></div>
        <div class="aksi">
            <a class="tombol" href="<?php echo html_escape(bagikan_wa($row->pengumuman_judul, site_url('pengumuman/baca/' . $row->pengumuman_id))); ?>">Bagikan lewat WhatsApp</a>
            <a class="tautan" href="<?php echo site_url('pengumuman'); ?>">Semua pengumuman</a>
        </div>
</div></article>
<?php $this->load->view('depan/_bawah'); ?>
