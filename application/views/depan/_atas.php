<?php
// Kerangka atas semua halaman publik.
// $judul; pilihan: $bagian (menu aktif + label di atas judul), $pengantar, $ringkasan, $gambar, $tanpa_kop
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
    <meta name="theme-color" content="#075535">
    <meta property="og:title" content="<?php echo html_escape($judul); ?>">
    <meta property="og:description" content="<?php echo $ringkasan; ?>">
    <meta property="og:image" content="<?php echo isset($gambar) ? $gambar : base_url('theme/images/profil10.jpg'); ?>">
    <link rel="icon" href="<?php echo base_url('theme/images/tutwuri-192.png'); ?>">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap">
    <link rel="stylesheet" href="<?php echo aset('theme/css/situs.css'); ?>">
    <script>
        // gerak hanya dinyalakan bila pengunjung tidak meminta hemat gerak atau hemat data
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches && !(navigator.connection && navigator.connection.saveData)) document.documentElement.classList.add('gerak');
    </script>
</head>

<body>
    <a class="lewati" href="#isi">Langsung ke isi</a>
    <header class="kepala">
        <div class="wadah">
            <a class="nama" href="<?php echo site_url(); ?>"><img src="<?php echo base_url('theme/images/tutwuri-192.png'); ?>" alt="" width="44" height="44">SD Negeri 1 Sumampir</a>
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
            <div class="kop"><div class="wadah">
                <?php if ($bagian): ?><p class="label"><?php echo $bagian; ?></p><?php endif; ?>
                <h1><?php echo html_escape($judul); ?></h1>
                <?php if (isset($pengantar)): ?><p class="pengantar"><?php echo $pengantar; ?></p><?php endif; ?>
            </div></div>
        <?php endif; ?>
