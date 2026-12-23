<?php $this->load->view('depan/_atas', array('judul' => 'SD Negeri 1 Sumampir', 'tanpa_kop' => TRUE));

$jam = (int) date('G');
$langit = $jam < 5 || $jam >= 18 ? 'malam' : ($jam < 10 ? 'pagi' : ($jam < 15 ? 'siang' : 'sore'));
$kini = date('Y-m-d');
$berjalan = $berikut = NULL;
foreach ($agenda->result() as $a) {
	if ($a->agenda_mulai <= $kini) $berjalan = $berjalan ?: $a;
	else $berikut = $berikut ?: $a;
}
// lembar tanggal; hiasan saja, tanggalnya selalu tertulis juga sebagai teks
$sobek = function ($tanggal) {
	$t = strtotime($tanggal);
	echo '<span class="sobek' . (date('N', $t) === '7' ? ' minggu' : '') . '" aria-hidden="true"><b>' . BULAN[(int) date('n', $t)] . '</b><strong>' . date('j', $t) . '</strong><i>' . HARI[(int) date('N', $t)] . '</i></span>';
};
// pintasan: alamat, judul, keterangan, gambar ikon (path SVG 24x24)
$pintas = array(
	array('spmb', 'Daftar murid baru', 'Syarat dan formulir SPMB', 'M12 3v18M3 12h18'),
	array('pengumuman', 'Pengumuman', 'Info resmi sekolah', 'M4 10v4h3l9 5V5L7 10H4zM19.5 9.5a4 4 0 0 1 0 5'),
	array('agenda', 'Agenda', 'Jadwal kegiatan', 'M4 6h16v14H4zM4 10.5h16M8 3v4M16 3v4'),
	array('download', 'Unduhan', 'Formulir dan surat', 'M12 4v11M7.5 11l4.5 4.5 4.5-4.5M4 20h16'),
	array('contact', 'Hubungi sekolah', 'Telepon atau kirim pesan', 'M4 5h16v11H10l-5 4v-4H4z'),
);
?>

<section class="wadah pembuka">
    <div>
        <h1>SD Negeri 1 Sumampir</h1>
        <p>Sekolah dasar negeri di kaki Gunung Slamet, Purwokerto Utara, Banyumas.</p>
        <div class="aksi">
            <a class="tombol" href="<?php echo site_url('spmb'); ?>">Daftar murid baru</a>
            <a class="tombol tombol-garis" href="<?php echo site_url('pengumuman'); ?>">Lihat pengumuman</a>
        </div>
    </div>
    <div class="lukisan <?php echo $langit; ?>">
        <?php $this->load->view('depan/_gerbang'); ?>
        <div class="hari-ini">
            <?php $sobek($kini); ?>
            <div>
                <p>Hari ini, <?php echo HARI[(int) date('N')] . ' ' . tanggal_indo($kini); ?></p>
                <?php if ($berjalan): ?><p><strong><?php echo html_escape($berjalan->agenda_nama); ?></strong></p><?php endif; ?>
                <?php if ($berikut): ?><p><?php echo html_escape($berikut->agenda_nama) . ', <strong>' . sisa_hari($berikut->agenda_mulai, $kini) . '</strong>'; ?></p><?php endif; ?>
            </div>
        </div>
    </div>
</section>

<nav class="wadah" aria-label="Paling sering dicari">
    <ul class="pintas">
        <?php foreach ($pintas as $p): ?>
            <li><a href="<?php echo site_url($p[0]); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo $p[3]; ?>" /></svg><span><?php echo $p[1]; ?><small><?php echo $p[2]; ?></small></span></a></li>
        <?php endforeach; ?>
    </ul>
</nav>

<div class="bagian wadah kabar-kisi">
    <section>
        <div class="kepala-bagian">
            <h2>Pengumuman terbaru</h2>
            <?php if ($pengumuman->num_rows()): ?><a class="tautan" href="<?php echo site_url('pengumuman'); ?>">Semua pengumuman</a><?php endif; ?>
        </div>
        <?php foreach ($pengumuman->result() as $n => $row): ?>
            <article class="<?php echo $n ? 'butir' : 'utama'; ?>">
                <time><?php echo tanggal_indo($row->pengumuman_tanggal); ?></time>
                <h3><a href="<?php echo site_url('pengumuman/baca/' . $row->pengumuman_id); ?>"><?php echo html_escape($row->pengumuman_judul); ?></a></h3>
                <?php if (!$n): ?><p><?php echo cuplikan($row->pengumuman_deskripsi, 28); ?></p><?php endif; ?>
            </article>
        <?php endforeach; ?>
        <?php if (!$pengumuman->num_rows()): ?>
            <p class="kosong">Belum ada pengumuman. Pengumuman baru dari sekolah akan muncul di sini.</p>
        <?php endif; ?>
    </section>
    <section>
        <div class="kepala-bagian">
            <h2>Agenda terdekat</h2>
            <a class="tautan" href="<?php echo site_url('agenda'); ?>">Semua agenda</a>
        </div>
        <?php foreach ($agenda->result() as $row): ?>
            <article class="janji">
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
    </section>
</div>

<?php if ($berita->num_rows()): ?>
    <section class="bagian wadah">
        <div class="kepala-bagian">
            <h2>Cerita dari sekolah</h2>
            <a class="tautan" href="<?php echo site_url('artikel'); ?>">Semua berita</a>
        </div>
        <div class="cerita">
            <?php foreach ($berita->result() as $n => $row): ?>
                <article>
                    <img src="<?php echo base_url('assets/images/' . $row->tulisan_gambar); ?>" loading="lazy" alt="">
                    <div>
                        <time><?php echo tanggal_indo($row->tulisan_tanggal); ?></time>
                        <h3><a href="<?php echo site_url('artikel/' . $row->tulisan_slug); ?>"><?php echo html_escape($row->tulisan_judul); ?></a></h3>
                        <?php if (!$n): ?><p><?php echo cuplikan($row->tulisan_isi, 34); ?></p><?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($prestasi->num_rows()): ?>
    <section class="bagian wadah">
        <div class="piala">
            <img src="<?php echo base_url('theme/images/prestasi.jpg'); ?>" width="1600" height="900" loading="lazy" alt="Tiga piala FLS2N: juara dua seni tari, juara dua kriya anyam, dan juara tiga gambar bercerita">
            <div>
                <h2>Prestasi siswa</h2>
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
        </div>
    </section>
<?php endif; ?>

<?php if ($this->config->item('visi')): ?>
    <section class="bagian wadah">
        <div class="visi">
            <h2>Visi sekolah</h2>
            <p class="kalimat-visi"><?php echo html_escape($this->config->item('visi')); ?></p>
            <a class="tautan" href="<?php echo site_url('visi_misi'); ?>">Baca visi dan misi</a>
        </div>
    </section>
<?php endif; ?>

<?php if ($galeri->num_rows()): ?>
    <section class="bagian wadah">
        <div class="kepala-bagian">
            <h2>Dari galeri</h2>
            <a class="tautan" href="<?php echo site_url('galeri'); ?>">Buka galeri</a>
        </div>
        <div class="foto-kisi">
            <?php foreach ($galeri->result() as $row): ?>
                <a href="<?php echo site_url('galeri'); ?>"><img src="<?php echo base_url('assets/images/' . $row->galeri_gambar); ?>" loading="lazy" alt="<?php echo html_escape($row->galeri_judul); ?>"></a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section class="bagian wadah daftar">
    <div>
        <h2>Cara mendaftar murid baru</h2>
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
    <figure>
        <img src="<?php echo base_url('theme/images/profil10.jpg'); ?>" width="1600" height="900" loading="lazy" alt="Gerbang SD Negeri 1 Sumampir dengan tembok hijau dan papan nama sekolah">
        <figcaption>Gerbang sekolah di Jl. Riyanto No. 10.</figcaption>
    </figure>
</section>
<?php $this->load->view('depan/_bawah'); ?>
