<?php $this->load->view('depan/_atas', array('judul' => 'Galeri', 'pengantar' => 'Foto kegiatan sekolah, dikelompokkan per acara.')); ?>

<?php
$album = array();
foreach ($all_galeri->result() as $row) $album[$row->album_nama][] = $row;
foreach ($album as $nama => $foto): ?>
    <section class="album baris">
        <div class="pinggir"><h2 class="tgl"><?php echo html_escape($nama); ?></h2> <?php echo count($foto); ?> foto</div>
        <div class="isi foto-kisi">
            <?php foreach ($foto as $row): ?>
                <a class="akan" href="<?php echo base_url('assets/images/' . $row->galeri_gambar); ?>"><img src="<?php echo base_url('assets/images/' . $row->galeri_gambar); ?>" loading="lazy" alt="<?php echo html_escape($row->galeri_judul); ?>"></a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>
<?php if (!$album): ?>
    <div class="bagian rapat baris">
        <div class="pinggir"></div>
        <div class="isi"><p class="kosong">Belum ada foto. Foto kegiatan sekolah akan ditampilkan di sini.</p></div>
    </div>
<?php else: ?>
    <dialog class="lihat" aria-label="Lihat foto">
        <img src="data:," alt="">
        <form method="dialog">
            <button type="button" data-geser="-1">Sebelumnya</button>
            <p></p>
            <button type="button" data-geser="1">Berikutnya</button>
            <button>Tutup</button>
        </form>
    </dialog>
<?php endif; ?>
<?php $this->load->view('depan/_bawah'); ?>
