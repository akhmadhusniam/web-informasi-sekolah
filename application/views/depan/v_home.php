<?php $this->load->view('depan/_atas', array('judul' => 'SD Negeri 1 Sumampir', 'tanpa_kop' => TRUE));

$jam = (int) date('G');
$langit = $jam < 5 || $jam >= 18 ? 'malam' : ($jam < 10 ? 'pagi' : ($jam < 15 ? 'siang' : 'sore'));
$kini = date('Y-m-d');
$berjalan = $berikut = NULL;
foreach ($agenda->result() as $a) {
	if ($a->agenda_mulai <= $kini) $berjalan = $berjalan ?: $a;
	else $berikut = $berikut ?: $a;
}
// lembar kalender sobek; hiasan saja, tanggalnya selalu tertulis juga sebagai teks
$sobek = function ($tanggal) {
	$t = strtotime($tanggal);
	echo '<span class="sobek' . (date('N', $t) === '7' ? ' minggu' : '') . '" aria-hidden="true"><b>' . BULAN[(int) date('n', $t)] . '</b><strong>' . date('j', $t) . '</strong><i>' . HARI[(int) date('N', $t)] . '</i></span>';
};
?>

<section class="pembuka <?php echo $langit; ?>" data-adegan>
    <div class="pembuka-layar">
        <?php $this->load->view('depan/_gerbang'); ?>
        <div class="pembuka-kata">
            <h1 class="tulis"><span>SD Negeri 1 </span><span>Sumampir</span></h1>
            <div class="pembuka-dua">
                <div>
                    <p>Sekolah dasar negeri di kaki Gunung Slamet, Purwokerto Utara. Pengumuman, agenda, dan cerita dari kelas ada di balik gerbang ini.</p>
                    <div class="aksi">
                        <a class="tombol" href="#kabar">Masuk, baca kabar</a>
                        <a class="tombol tombol-garis" href="<?php echo site_url('spmb'); ?>">Info SPMB</a>
                    </div>
                </div>
                <div class="hari-ini">
                    <?php $sobek($kini); ?>
                    <div>
                        <p>Hari ini, <?php echo HARI[(int) date('N')] . ' ' . tanggal_indo($kini); ?></p>
                        <?php if ($berjalan): ?><p><strong><?php echo html_escape($berjalan->agenda_nama); ?></strong></p><?php endif; ?>
                        <?php if ($berikut): ?><p><?php echo html_escape($berikut->agenda_nama) . ', <strong>' . sisa_hari($berikut->agenda_mulai, $kini) . '</strong>'; ?></p><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bagian baris" id="kabar">
    <div class="pinggir"></div>
    <div class="isi kabar-kisi">
        <div>
            <h2 class="tulis akan">Pengumuman</h2>
            <?php foreach ($pengumuman->result() as $n => $row): ?>
                <article class="<?php echo $n ? 'butir' : 'utama'; ?> akan">
                    <time><?php echo tanggal_indo($row->pengumuman_tanggal); ?></time>
                    <div>
                        <h3><a href="<?php echo site_url('pengumuman/baca/' . $row->pengumuman_id); ?>"><?php echo html_escape($row->pengumuman_judul); ?></a></h3>
                        <?php if (!$n): ?><p><?php echo cuplikan($row->pengumuman_deskripsi, 40); ?></p><?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$pengumuman->num_rows()): ?>
                <p class="kosong">Belum ada pengumuman. Pengumuman baru dari sekolah akan muncul di sini.</p>
            <?php else: ?>
                <a class="tautan" href="<?php echo site_url('pengumuman'); ?>">Semua pengumuman</a>
            <?php endif; ?>
        </div>
        <div>
            <h2 class="tulis akan">Agenda</h2>
            <?php foreach ($agenda->result() as $row): ?>
                <article class="janji akan">
                    <?php $sobek($row->agenda_mulai); ?>
                    <div>
                        <h3><a href="<?php echo site_url('agenda') . '#a' . $row->agenda_id; ?>"><?php echo html_escape($row->agenda_nama); ?></a></h3>
                        <p><?php echo rentang_indo($row->agenda_mulai, $row->agenda_selesai); ?></p>
                        <p><?php echo html_escape(implode(', ', array_filter(array($row->agenda_waktu, $row->agenda_tempat)))); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$agenda->num_rows()): ?>
                <p class="kosong">Belum ada kegiatan yang dijadwalkan.</p>
            <?php endif; ?>
            <a class="tautan" href="<?php echo site_url('agenda'); ?>">Semua agenda</a>
        </div>
    </div>
</section>

<?php if ($berita->num_rows()): ?>
    <section class="bagian rapat baris">
        <div class="pinggir"></div>
        <div class="isi">
            <h2 class="tulis akan">Cerita dari sekolah</h2>
            <div class="cerita">
                <?php foreach ($berita->result() as $n => $row): ?>
                    <article class="akan">
                        <img src="<?php echo base_url('assets/images/' . $row->tulisan_gambar); ?>" loading="lazy" alt="">
                        <div>
                            <time><?php echo tanggal_indo($row->tulisan_tanggal); ?></time>
                            <h3><a href="<?php echo site_url('artikel/' . $row->tulisan_slug); ?>"><?php echo html_escape($row->tulisan_judul); ?></a></h3>
                            <?php if (!$n): ?><p><?php echo cuplikan($row->tulisan_isi, 34); ?></p><?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <a class="tautan" href="<?php echo site_url('artikel'); ?>">Semua berita</a>
        </div>
    </section>
<?php endif; ?>

<?php if ($prestasi->num_rows()): ?>
    <section class="piala">
        <img src="<?php echo base_url('theme/images/prestasi.jpg'); ?>" width="1600" height="900" loading="lazy" alt="Tiga piala FLS2N: juara dua seni tari, juara dua kriya anyam, dan juara tiga gambar bercerita">
        <div>
            <h2 class="tulis akan">Prestasi siswa</h2>
            <?php $ajang = NULL;
            foreach ($prestasi->result() as $row): ?>
                <?php if ($row->prestasi_ajang !== $ajang): // satu judul untuk lomba-lomba dari ajang yang sama ?>
                    <?php if ($ajang !== NULL) echo '</dl>'; ?>
                    <p><?php echo html_escape($ajang = $row->prestasi_ajang); ?></p>
                    <dl>
                <?php endif; ?>
                <div><dt><?php echo html_escape($row->prestasi_lomba); ?></dt><dd><?php echo html_escape($row->prestasi_hasil); ?></dd></div>
            <?php endforeach; ?>
            </dl>
        </div>
    </section>
<?php endif; ?>

<?php if ($this->config->item('visi')): ?>
    <section class="papan-tulis">
        <canvas class="coretan" aria-hidden="true"></canvas>
        <h2>Visi sekolah</h2>
        <p class="tulis"><?php echo html_escape($this->config->item('visi')); ?></p>
        <p><a class="tautan" href="<?php echo site_url('visi_misi'); ?>">Baca visi dan misi</a></p>
        <p class="kapur" hidden>Papan ini boleh dicoret. Tekan dan geser tetikus. <button type="button">Hapus coretan</button></p>
    </section>
<?php endif; ?>

<?php if ($galeri->num_rows()): ?>
    <section class="bagian baris">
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

<section class="bagian baris">
    <div class="pinggir"></div>
    <div class="isi daftar">
        <div>
            <h2 class="tulis akan">Mau sekolah di sini?</h2>
            <ol class="misi">
                <li>Siapkan NISN, NIK, nomor Kartu Keluarga, dan data orang tua atau wali.</li>
                <li>Isi formulir online, lalu catat kode pendaftaran.</li>
                <li>Masuk lagi dengan kode itu untuk melengkapi data dan mencetak kartu peserta.</li>
            </ol>
            <div class="aksi">
                <a class="tombol" href="<?php echo site_url('spmb'); ?>">Baca Info SPMB</a>
                <a class="tautan" href="<?php echo site_url('contact'); ?>">Tanya sekolah</a>
            </div>
        </div>
        <figure class="akan">
            <img src="<?php echo base_url('theme/images/profil10.jpg'); ?>" width="1600" height="900" loading="lazy" alt="Gerbang SD Negeri 1 Sumampir dengan tembok hijau dan papan nama sekolah">
            <figcaption>Gerbang aslinya, di Jl. Riyanto No. 10.</figcaption>
        </figure>
    </div>
</section>
<?php $this->load->view('depan/_bawah'); ?>
