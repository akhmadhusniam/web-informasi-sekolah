<?php defined('BASEPATH') OR exit('No direct script access allowed'); $akar = config_item('base_url'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman tidak ditemukan | SD Negeri 1 Sumampir</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap">
    <link rel="stylesheet" href="<?php echo $akar; ?>theme/css/situs.css">
</head>

<body>
    <main class="tengah">
        <div>
            <img src="<?php echo $akar; ?>theme/images/tutwuri-192.png" alt="" width="56" height="56">
            <h1>Halaman ini tidak ada</h1>
            <p>Mungkin alamatnya salah ketik, atau halamannya sudah dihapus.</p>
            <a class="tombol" href="<?php echo $akar; ?>">Ke halaman depan</a>
        </div>
    </main>
</body>

</html>
