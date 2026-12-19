<?php $this->load->view('depan/_atas', array('judul' => $title, 'bagian' => 'Kabar', 'tanpa_kop' => TRUE, 'ringkasan' => cuplikan($blog, 28), 'gambar' => base_url('assets/images/' . $image))); ?>

<article class="bagian baris">
    <div class="pinggir">
        <span class="tgl"><?php echo tanggal_indo($tanggal); ?></span>
        <?php echo html_escape($kategori); ?><br>
        Oleh <?php echo html_escape($author); ?>
    </div>
    <div class="isi">
        <h1 class="judul-artikel"><?php echo html_escape($title); ?></h1>
        <figure class="sampul"><img src="<?php echo base_url('assets/images/' . $image); ?>" alt=""></figure>
        <div class="prosa"><?php echo $blog; ?></div>
        <div class="aksi">
            <a class="tombol" href="<?php echo html_escape(bagikan_wa($title, site_url('artikel/' . $slug))); ?>">Bagikan lewat WhatsApp</a>
            <a class="tautan" href="<?php echo site_url('artikel'); ?>">Semua berita</a>
        </div>
    </div>
</article>
<?php if ($populer->num_rows() > 1): ?>
    <section class="bagian rapat baris">
        <div class="pinggir"></div>
        <div class="isi">
            <h2 class="tulis akan">Baca juga</h2>
            <?php foreach ($populer->result() as $row): if ($row->tulisan_slug === $slug) continue; ?>
                <article class="butir">
                    <time><?php echo tanggal_indo($row->tulisan_tanggal); ?></time>
                    <h4><a href="<?php echo site_url('artikel/' . $row->tulisan_slug); ?>"><?php echo html_escape($row->tulisan_judul); ?></a></h4>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<?php $this->load->view('depan/_bawah'); ?>
