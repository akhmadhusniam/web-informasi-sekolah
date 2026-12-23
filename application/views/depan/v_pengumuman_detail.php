<?php $this->load->view('depan/_atas', array('judul' => $row->pengumuman_judul, 'bagian' => 'Kabar', 'tanpa_kop' => TRUE, 'ringkasan' => cuplikan($row->pengumuman_deskripsi, 28))); ?>

<article class="bagian baris">
    <div class="pinggir">
        <span class="tgl"><?php echo tanggal_indo($row->pengumuman_tanggal); ?></span>
        Pengumuman
    </div>
    <div class="isi">
        <h1 class="judul-artikel"><?php echo html_escape($row->pengumuman_judul); ?></h1>
        <div class="teks"><p><?php echo paragraf($row->pengumuman_deskripsi); ?></p></div>
        <div class="aksi">
            <a class="tombol" href="<?php echo html_escape(bagikan_wa($row->pengumuman_judul, site_url('pengumuman/baca/' . $row->pengumuman_id))); ?>">Bagikan lewat WhatsApp</a>
            <a class="tautan" href="<?php echo site_url('pengumuman'); ?>">Semua pengumuman</a>
        </div>
    </div>
</article>
<?php $this->load->view('depan/_bawah'); ?>
