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
	array(cuplikan('<p>satu</p><p>dua &amp; tiga</p>', 3), 'satu dua &amp; …'),
	array(cuplikan('&lt;script&gt;x', 5), '&lt;script&gt;x'),
	array(paragraf("a <b>b</b> \"c\""), 'a b &quot;c&quot;'),
	array(strpos(paragraf('lihat https://contoh.id/a?b=1&c=2'), '<a href="https://contoh.id/a?b=1&amp;c=2"') !== FALSE, TRUE),
	array(strpos(paragraf('https://x.id/"onmouseover="alert(1)'), '"onmouseover') === FALSE, TRUE),
);
$gagal = 0;
foreach ($uji as $n => $u) if ($u[0] !== $u[1]) { $gagal++; echo "GAGAL #$n: ".var_export($u[0], TRUE).' seharusnya '.var_export($u[1], TRUE)."\n"; }
echo count($uji) - $gagal, '/', count($uji), " lulus\n";
exit($gagal ? 1 : 0);
