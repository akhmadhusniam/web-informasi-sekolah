<?php $this->load->view('depan/_atas', array('judul' => 'SD Negeri 1 Sumampir', 'tanpa_kop' => TRUE)); ?>

<section class="pembuka" data-adegan>
    <div class="pembuka-layar">
        <canvas class="coretan" aria-hidden="true"></canvas>
        <h1 class="tulis bergaris"><span>SD Negeri 1 </span><span>Sumampir</span></h1>
        <div class="pembuka-kata">
            <p>Sekolah dasar negeri di Purwokerto Utara, Banyumas. Di sini orang tua bisa membaca pengumuman, agenda, dan kabar dari sekolah.</p>
            <div class="aksi">
                <a class="tombol" href="#kabar">Baca kabar terbaru</a>
                <a class="tombol tombol-garis" href="<?php echo site_url('spmb'); ?>">Info SPMB</a>
            </div>
        </div>
        <figure class="pembuka-foto">
            <img src="<?php echo base_url('theme/images/profil10.jpg'); ?>" width="1600" height="900" alt="Gerbang SD Negeri 1 Sumampir dengan tembok hijau dan papan nama sekolah" fetchpriority="high">
            <figcaption>Jl. Riyanto No. 10, Purwokerto Utara</figcaption>
        </figure>
    </div>
</section>

<section class="bagian baris" id="kabar">
    <div class="pinggir"></div>
    <div class="isi kabar-kisi">
        <div class="kabar-daftar">
            <h2 class="tulis akan">Kabar sekolah</h2>
            <ul>
                <li><a href="#panel-pengumuman" class="kini">Pengumuman</a></li>
                <li><a href="#panel-agenda">Agenda terdekat</a></li>
                <li><a href="#panel-berita">Berita</a></li>
            </ul>
        </div>
        <div>
            <section class="panel" id="panel-pengumuman">
                <h3>Pengumuman</h3>
                <?php foreach ($pengumuman->result() as $row): ?>
                    <article class="butir akan">
                        <time><?php echo tanggal_indo($row->pengumuman_tanggal); ?></time>
                        <div>
                            <h4><a href="<?php echo site_url('pengumuman') . '#p' . $row->pengumuman_id; ?>"><?php echo html_escape($row->pengumuman_judul); ?></a></h4>
                            <p><?php echo cuplikan($row->pengumuman_deskripsi, 24); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php if (!$pengumuman->num_rows()): ?>
                    <p class="kosong">Belum ada pengumuman. Pengumuman baru dari sekolah akan muncul di sini.</p>
                <?php else: ?>
                    <a class="tautan" href="<?php echo site_url('pengumuman'); ?>">Semua pengumuman</a>
                <?php endif; ?>
            </section>
            <section class="panel" id="panel-agenda">
                <h3>Agenda terdekat</h3>
                <?php foreach ($agenda->result() as $row): ?>
                    <article class="butir akan">
                        <time><?php echo rentang_indo($row->agenda_mulai, $row->agenda_selesai); ?></time>
                        <div>
                            <h4><a href="<?php echo site_url('agenda') . '#a' . $row->agenda_id; ?>"><?php echo html_escape($row->agenda_nama); ?></a></h4>
                            <p><?php echo html_escape(implode(', ', array_filter(array($row->agenda_waktu, $row->agenda_tempat)))); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php if (!$agenda->num_rows()): ?>
                    <p class="kosong">Belum ada kegiatan yang dijadwalkan.</p>
                <?php endif; ?>
                <a class="tautan" href="<?php echo site_url('agenda'); ?>">Semua agenda</a>
            </section>
            <section class="panel" id="panel-berita">
                <h3>Berita</h3>
                <?php foreach ($berita->result() as $row): ?>
                    <article class="butir akan">
                        <time><?php echo tanggal_indo($row->tulisan_tanggal); ?></time>
                        <div>
                            <h4><a href="<?php echo site_url('artikel/' . $row->tulisan_slug); ?>"><?php echo html_escape($row->tulisan_judul); ?></a></h4>
                            <p><?php echo cuplikan($row->tulisan_isi, 24); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php if (!$berita->num_rows()): ?>
                    <p class="kosong">Belum ada berita. Cerita kegiatan sekolah akan ditulis di sini.</p>
                <?php else: ?>
                    <a class="tautan" href="<?php echo site_url('artikel'); ?>">Semua berita</a>
                <?php endif; ?>
            </section>
        </div>
    </div>
</section>

<?php if ($this->config->item('visi')): ?>
    <section class="visi" data-adegan>
        <div class="visi-layar">
            <h2>Visi sekolah</h2>
            <p class="tulis">
                <?php foreach (explode(' ', $this->config->item('visi')) as $n => $kata): // letak awal acak tetapi tetap ?>
                    <span style="--x:<?php echo crc32($kata . $n) % 80 - 45; ?>;--y:<?php echo crc32($n . $kata) % 90 - 45; ?>;--r:<?php echo crc32('r' . $kata . $n) % 70 - 35; ?>"><?php echo html_escape($kata); ?></span>
                <?php endforeach; ?>
            </p>
            <p><a class="tautan" href="<?php echo site_url('visi_misi'); ?>">Baca visi dan misi</a></p>
        </div>
    </section>
<?php endif; ?>

<section class="bagian baris">
    <div class="pinggir"></div>
    <div class="isi piala">
        <div>
            <h2 class="tulis akan">Prestasi siswa</h2>
            <table class="rapor">
                <thead>
                    <tr><th scope="col">Cabang lomba FLS2N</th><th scope="col">Hasil</th></tr>
                </thead>
                <tbody>
                    <tr><th scope="row">Seni tari</th><td>Juara II</td></tr>
                    <tr><th scope="row">Kriya anyam</th><td>Juara II</td></tr>
                    <tr><th scope="row">Gambar bercerita</th><td>Juara III</td></tr>
                </tbody>
            </table>
            <p>Festival dan Lomba Seni Siswa Nasional, tingkat Kecamatan Purwokerto Utara.</p>
        </div>
        <img class="akan" src="<?php echo base_url('theme/images/prestasi.jpg'); ?>" width="1600" height="900" loading="lazy" alt="Tiga piala FLS2N: juara dua seni tari, juara dua kriya anyam, dan juara tiga gambar bercerita">
    </div>
</section>

<?php if ($galeri->num_rows()): ?>
    <section class="bagian rapat baris">
        <div class="pinggir"></div>
        <div class="isi">
            <h2 class="tulis akan">Dari galeri</h2>
            <div class="foto-kisi">
                <?php foreach ($galeri->result() as $row): ?>
                    <a class="akan" href="<?php echo site_url('galeri'); ?>"><img src="<?php echo base_url('assets/images/' . $row->galeri_gambar); ?>" loading="lazy" alt="<?php echo html_escape($row->galeri_judul); ?>"></a>
                <?php endforeach; ?>
            </div>
            <a class="tautan" href="<?php echo site_url('galeri'); ?>">Buka galeri</a>
        </div>
    </section>
<?php endif; ?>
<?php $this->load->view('depan/_bawah'); ?>
