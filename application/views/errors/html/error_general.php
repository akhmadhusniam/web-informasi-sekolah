<?php defined('BASEPATH') OR exit('No direct script access allowed');
$akar = config_item('base_url');
// pesan bawaan CodeIgniter saat token CSRF tidak cocok, biasanya karena formulir dibiarkan terbuka lebih dari 2 jam
$kedaluwarsa = trim(strip_tags($message)) === 'The action you have requested is not allowed.';
$judul = $kedaluwarsa ? 'Formulir kedaluwarsa' : ($status_code == 403 ? 'Tidak ada akses' : 'Terjadi kesalahan');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?php echo $judul; ?> | SD Negeri 1 Sumampir</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Andika:wght@400;700&amp;family=Playwrite+ID&amp;display=swap">
    <link rel="stylesheet" href="<?php echo $akar; ?>theme/css/situs.css">
</head>

<body>
    <main class="lembar layar-penuh">
        <div class="kop bergaris baris"><p class="pinggir"><span><?php echo (int) $status_code; ?></span></p><div class="isi"><h1 class="tulis"><?php echo $judul; ?></h1></div></div>
        <div class="baris"><div class="pinggir"></div><div class="isi">
            <?php if ($kedaluwarsa): ?>
                <p class="pengantar">Halaman ini terlalu lama dibiarkan terbuka, jadi demi keamanan isiannya tidak dikirim. Kembali ke halaman sebelumnya, muat ulang, lalu kirim lagi.</p>
            <?php elseif ($status_code == 403): // pesan hak akses dari aplikasi ini sendiri, aman ditampilkan ?>
                <div class="pengantar"><?php echo $message; ?></div>
            <?php else: ?>
                <p class="pengantar">Permintaan ini tidak bisa diproses. Coba lagi beberapa saat lagi.</p>
                <?php if (ENVIRONMENT !== 'production'): // detail hanya untuk pengembang ?>
                    <div class="teks"><?php echo $message; ?></div>
                <?php endif; ?>
            <?php endif; ?>
            <div class="aksi">
                <a class="tombol" href="<?php echo $akar; ?>">Ke halaman depan</a>
            </div>
        </div></div>
    </main>
</body>

</html>
