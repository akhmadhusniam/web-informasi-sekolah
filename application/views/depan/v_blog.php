<?php $this->load->view('depan/_atas', array('judul' => 'Berita', 'bagian' => 'Kabar', 'pengantar' => 'Cerita kegiatan, prestasi, dan keseharian di sekolah.')); ?>

<div class="baris">
    <div class="pinggir"></div>
    <div class="isi">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="saring">
            <form action="<?php echo site_url('blog/search'); ?>" method="get" role="search">
                <input type="search" name="keyword" placeholder="Cari judul berita" aria-label="Cari judul berita" value="<?php echo html_escape((string) $this->input->get('keyword', TRUE)); ?>" required>
                <button class="tombol" type="submit">Cari</button>
            </form>
            <?php if ($category->num_rows()): ?>
                <ul aria-label="Kategori">
                    <li><a href="<?php echo site_url('artikel'); ?>">Semua</a></li>
                    <?php foreach ($category->result() as $row): ?>
                        <li><a href="<?php echo site_url('blog/kategori/' . str_replace(' ', '-', $row->kategori_nama)); ?>"><?php echo html_escape($row->kategori_nama); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php foreach ($data->result() as $row): ?>
    <article class="catatan baris akan">
        <div class="pinggir">
            <span class="tgl"><?php echo tanggal_indo($row->tulisan_tanggal); ?></span>
            <?php echo html_escape($row->tulisan_kategori_nama); ?>
        </div>
        <div class="isi bergambar">
            <div>
                <h2><a href="<?php echo site_url('artikel/' . $row->tulisan_slug); ?>"><?php echo html_escape($row->tulisan_judul); ?></a></h2>
                <p><?php echo cuplikan($row->tulisan_isi, 36); ?></p>
            </div>
            <a href="<?php echo site_url('artikel/' . $row->tulisan_slug); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo base_url('assets/images/' . $row->tulisan_gambar); ?>" loading="lazy" alt=""></a>
        </div>
    </article>
<?php endforeach; ?>
<div class="bagian rapat baris">
    <div class="pinggir"></div>
    <div class="isi">
        <?php if (!$data->num_rows()): ?>
            <p class="kosong">Belum ada berita. Cerita kegiatan sekolah akan ditulis di sini.</p>
        <?php endif; ?>
        <?php echo isset($page) ? $page : ''; ?>
    </div>
</div>
<?php $this->load->view('depan/_bawah'); ?>
