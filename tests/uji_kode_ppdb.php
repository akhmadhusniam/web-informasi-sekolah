<?php
// Jalankan: php tests/uji_kode_ppdb.php
require __DIR__ . '/../PPDB_SD-master/config/session.php';

$uji = array();
$kode = array();
for ($i = 0; $i < 2000; $i++) $kode[] = buat_kode();
$uji[] = array(count(preg_grep('/^[A-HJKMNP-Z2-9]{4}-[A-HJKMNP-Z2-9]{4}$/', $kode)), 2000); // tanpa 0, 1, I, L, O
$uji[] = array(count(array_unique($kode)), 2000);
$uji[] = array(rapikan_kode(' abcd efgh '), 'ABCDEFGH');
$uji[] = array(rapikan_kode('ABCD-EFGH'), 'ABCDEFGH');
$uji[] = array(rapikan_kode(null), '');
$h = hash_kode('ABCD-EFGH');
$uji[] = array(password_verify(rapikan_kode('abcd efgh'), $h), TRUE);
$uji[] = array(password_verify(rapikan_kode('ABCD-EFGX'), $h), FALSE);
$uji[] = array(strpos(kotak_kode('ABCD-EFGH', '<b>Anak</b>'), '<b>Anak') === FALSE, TRUE);

$gagal = 0;
foreach ($uji as $n => $u) if ($u[0] !== $u[1]) { $gagal++; echo "GAGAL #$n: " . var_export($u[0], TRUE) . ' seharusnya ' . var_export($u[1], TRUE) . "\n"; }
echo count($uji) - $gagal, '/', count($uji), " lulus\n";
exit($gagal ? 1 : 0);
