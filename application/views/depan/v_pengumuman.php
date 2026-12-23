<?php $this->load->view('depan/_atas', array('judul' => 'Pengumuman', 'bagian' => 'Kabar', 'pengantar' => 'Pemberitahuan resmi dari sekolah untuk orang tua dan siswa.')); ?>

<?php foreach ($data->result() as $row): ?>
    <article class="catatan baris akan" id="p<?php echo $row->pengumuman_id; ?>">
        <div class="pinggir"><span class="tgl"><?php echo tanggal_indo($row->pengumuman_tanggal); ?></span></div>
        <div class="isi">
            <h2><a href="<?php echo site_url('pengumuman/baca/' . $row->pengumuman_id); ?>"><?php echo html_escape($row->pengumuman_judul); ?></a></h2>
            <div class="teks"><p><?php echo paragraf($row->pengumuman_deskripsi); ?></p></div>
            <div class="aksi"><a class="tautan" href="<?php echo html_escape(bagikan_wa($row->pengumuman_judul, site_url('pengumuman/baca/' . $row->pengumuman_id))); ?>">Bagikan lewat WhatsApp</a></div>
        </div>
    </article>
<?php endforeach; ?>
<div class="bagian rapat baris">
    <div class="pinggir"></div>
    <div class="isi">
        <?php if (!$data->num_rows()): ?>
            <p class="kosong">Belum ada pengumuman. Untuk hal mendesak, silakan <a href="<?php echo site_url('contact'); ?>">hubungi sekolah</a>.</p>
        <?php endif; ?>
        <?php echo $page; ?>
    </div>
</div>
<?php $this->load->view('depan/_bawah'); ?>
