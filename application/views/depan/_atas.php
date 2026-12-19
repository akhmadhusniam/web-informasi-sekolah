<?php
// Kerangka atas semua halaman publik.
// $judul; pilihan: $bagian (menu aktif + label garis tepi), $pengantar, $ringkasan, $gambar, $tanpa_kop
$kini = $this->uri->segment(1) ?: 'home';
$menu = function ($url, $teks, $kelas = '') use ($kini) {
	$aktif = in_array($kini, $url === 'artikel' ? array('artikel', 'blog') : array($url));
	echo '<a href="' . site_url($url) . '" class="' . trim($kelas . ($aktif ? ' kini' : '')) . '"' . ($aktif ? ' aria-current="page"' : '') . '>' . $teks . '</a>';
};
$bagian = isset($bagian) ? $bagian : '';
$ringkasan = isset($ringkasan) ? $ringkasan : 'Pengumuman, agenda, berita, dan informasi SD Negeri 1 Sumampir, Purwokerto Utara, Kabupaten Banyumas.';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $kini === 'home' ? 'SD Negeri 1 Sumampir' : html_escape($judul) . ' | SD Negeri 1 Sumampir'; ?></title>
    <meta name="description" content="<?php echo $ringkasan; ?>">
    <meta name="theme-color" content="#084a31">
    <meta property="og:title" content="<?php echo html_escape($judul); ?>">
    <meta property="og:description" content="<?php echo $ringkasan; ?>">
    <meta property="og:image" content="<?php echo isset($gambar) ? $gambar : base_url('theme/images/profil10.jpg'); ?>">
    <link rel="icon" href="<?php echo base_url('theme/images/tutwuri-192.png'); ?>">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Andika:wght@400;700&amp;family=Playwrite+ID&amp;display=swap">
    <link rel="stylesheet" href="<?php echo base_url('theme/css/situs.css'); ?>">
    <script>
        // gerak hanya dinyalakan bila pengunjung tidak meminta hemat gerak atau hemat data
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches && !(navigator.connection && navigator.connection.saveData)) document.documentElement.classList.add('gerak');
    </script>
</head>

<body>
    <a class="lewati" href="#isi">Langsung ke isi</a>
    <header class="kepala baris">
        <a class="lambang" href="<?php echo site_url(); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo base_url('theme/images/tutwuri-192.png'); ?>" alt="" width="48" height="48"></a>
        <div class="isi">
            <a class="nama" href="<?php echo site_url(); ?>">SD Negeri 1 Sumampir</a>
            <button class="menu-tombol" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
            <nav class="menu" id="menu" aria-label="Menu utama">
                <details name="menu">
                    <summary<?php echo $bagian === 'Profil' ? ' class="kini"' : ''; ?>>Profil</summary>
                    <div>
                        <?php $menu('about', 'Sambutan'); ?>
                        <?php if ($this->config->item('visi')) $menu('visi_misi', 'Visi &amp; Misi'); ?>
                        <?php $menu('guru', 'Guru'); ?>
                    </div>
                </details>
                <details name="menu">
                    <summary<?php echo $bagian === 'Kabar' ? ' class="kini"' : ''; ?>>Kabar</summary>
                    <div>
                        <?php $menu('pengumuman', 'Pengumuman'); ?>
                        <?php $menu('agenda', 'Agenda'); ?>
                        <?php $menu('artikel', 'Berita'); ?>
                    </div>
                </details>
                <?php $menu('galeri', 'Galeri'); ?>
                <?php $menu('download', 'Unduhan'); ?>
                <?php $menu('contact', 'Kontak'); ?>
                <?php $menu('spmb', 'Info SPMB', 'menu-spmb'); ?>
            </nav>
        </div>
    </header>
    <main class="lembar" id="isi">
        <?php if (empty($tanpa_kop)): ?>
            <div class="kop bergaris baris">
                <p class="pinggir"><span><?php echo $bagian; ?></span></p>
                <div class="isi"><h1 class="tulis"><?php echo html_escape($judul); ?></h1></div>
            </div>
            <?php if (isset($pengantar)): ?>
                <div class="baris"><div class="pinggir"></div><div class="isi"><p class="pengantar"><?php echo $pengantar; ?></p></div></div>
            <?php endif; ?>
        <?php endif; ?>
