<?php
// Jalankan: php tests/uji_situs_helper.php
define('BASEPATH', __DIR__.'/../system/');
date_default_timezone_set('Asia/Jakarta');
function html_escape($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
require BASEPATH.'helpers/url_helper.php';
require __DIR__.'/../application/helpers/situs_helper.php';

$uji = array(
	array(tanggal_indo('2026-01-12'), '12 Januari 2026'),
	array(tanggal_indo('2026-12-01 09:00:00'), '1 Desember 2026'),
	array(tanggal_indo(NULL), ''),
	array(tanggal_indo('0000-00-00'), ''),
	array(rentang_indo('2026-01-12', '2026-01-12'), '12 Januari 2026'),
	array(rentang_indo('2026-01-12', NULL), '12 Januari 2026'),
	array(rentang_indo('2026-01-12', '2026-01-14'), '12–14 Januari 2026'),
	array(rentang_indo('2026-01-30', '2026-02-02'), '30 Januari – 2 Februari 2026'),
	array(rentang_indo('2026-12-30', '2027-01-02'), '30 Desember 2026 – 2 Januari 2027'),
	array(sisa_hari('2027-01-01', '2026-12-31'), 'besok'),
	array(sisa_hari('2027-01-04', '2026-12-23'), '12 hari lagi'),
	array(cuplikan('<p>satu</p><p>dua &amp; tiga</p>', 3), 'satu dua &amp; …'),
	array(cuplikan('&lt;script&gt;x', 5), '&lt;script&gt;x'),
	array(paragraf("a <b>b</b> \"c\""), 'a b &quot;c&quot;'),
	array(strpos(paragraf('lihat https://contoh.id/a?b=1&c=2'), '<a href="https://contoh.id/a?b=1&amp;c=2"') !== FALSE, TRUE),
	array(strpos(paragraf('https://x.id/"onmouseover="alert(1)'), '"onmouseover') === FALSE, TRUE),
);
// foto HP tegak: piksel 800x400 dengan EXIF "putar 90 derajat", kiri merah dan kanan biru
if (function_exists('imagecreatetruecolor') && function_exists('exif_read_data')) {
	$f = tempnam(sys_get_temp_dir(), 'foto');
	$g = imagecreatetruecolor(800, 400);
	imagefilledrectangle($g, 0, 0, 399, 399, imagecolorallocate($g, 255, 0, 0));
	imagefilledrectangle($g, 400, 0, 799, 399, imagecolorallocate($g, 0, 0, 255));
	imagejpeg($g, $f, 95);
	$exif = "Exif\0\0MM\0*\0\0\0\x08\0\x01\x01\x12\0\x03\0\0\0\x01\0\x06\0\0\0\0\0\0";
	$isi = file_get_contents($f);
	file_put_contents($f, substr($isi, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($isi, 2));
	$sebelum = exif_read_data($f);
	$uji[] = array($sebelum['Orientation'], 6);
	$uji[] = array(rapikan_foto($f, 600), TRUE);
	$uji[] = array(array_slice(getimagesize($f), 0, 2), array(300, 600));
	$atas = imagecolorsforindex($h = imagecreatefromjpeg($f), imagecolorat($h, 150, 50));
	$uji[] = array($atas['red'] > 200 && $atas['blue'] < 60, TRUE);
	$uji[] = array(strpos(file_get_contents($f), 'Exif') === FALSE, TRUE);
	$p = imagecreatetruecolor(40, 20); imagesavealpha($p, TRUE); imagefill($p, 0, 0, imagecolorallocatealpha($p, 0, 0, 0, 127)); imagepng($p, $f);
	$uji[] = array(rapikan_foto($f, 600), TRUE);
	clearstatcache();
	$uji[] = array(array_slice(getimagesize($f), 0, 2), array(40, 20)); // foto kecil tidak diperbesar
	$uji[] = array(imagecolorsforindex($h = imagecreatefrompng($f), imagecolorat($h, 5, 5))['alpha'], 127);
	file_put_contents($f, 'bukan gambar');
	$uji[] = array(rapikan_foto($f, 600), FALSE);
	unlink($f);
} else echo "LEWAT: uji foto butuh ekstensi gd dan exif (jalankan dengan -d extension=gd)\n";

$gagal = 0;
foreach ($uji as $n => $u) if ($u[0] !== $u[1]) { $gagal++; echo "GAGAL #$n: ".var_export($u[0], TRUE).' seharusnya '.var_export($u[1], TRUE)."\n"; }
echo count($uji) - $gagal, '/', count($uji), " lulus\n";
exit($gagal ? 1 : 0);
