<?php defined('BASEPATH') OR exit('No direct script access allowed'); $akar = config_item('base_url'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman tidak ditemukan | SD Negeri 1 Sumampir</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Andika:wght@400;700&amp;family=Playwrite+ID&amp;display=swap">
    <link rel="stylesheet" href="<?php echo $akar; ?>theme/css/situs.css">
</head>

<body>
    <main class="lembar layar-penuh">
        <div class="kop bergaris baris"><p class="pinggir"><span>404</span></p><div class="isi"><h1 class="tulis">Halaman ini tidak ada</h1></div></div>
        <div class="baris"><div class="pinggir"></div><div class="isi">
            <p class="pengantar">Mungkin alamatnya salah ketik, atau halamannya sudah dihapus.</p>
            <a class="tombol" href="<?php echo $akar; ?>">Ke halaman depan</a>
        </div></div>
    </main>
</body>

</html>
