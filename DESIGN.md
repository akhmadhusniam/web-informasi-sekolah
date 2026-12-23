# Desain Situs SD Negeri 1 Sumampir: "Ceria dan modern"

Sumber kebenaran token dan komponen: `theme/css/situs.css` (situs, halaman depan dan halaman masuk PPDB), `assets/dist/css/panel.css` (panel admin), `PPDB_SD-master/assets/css/custom.css` (formulir dan panel PPDB). Dokumen ini menjelaskan alasannya.

Menggantikan desain "Buku Tulis" (garis buku, huruf sambung) pada 23 Desember 2026, karena dinilai kekanak-kanakan, kurang modern, dan sulit dipakai.

## 1. Tema dan suasana
Cerah, rapi, langsung ke isi. Keceriaan datang dari warna dan gambar gerbang sekolah, bukan dari huruf hias. Yang paling sering dicari orang tua harus terlihat di layar pertama.

## 2. Warna dan peran
| Variabel | Nilai | Peran |
|---|---|---|
| `--putih` | #FFFFFF | latar |
| `--alas` | #F5FAF6 | blok sekunder, latar panel |
| `--garis` | #DBE8DF | garis tepi kartu, pemisah |
| `--tinta` | #12291F | teks |
| `--tinta-lembut` | #4B6257 | keterangan |
| `--hijau` | #0B7A4B | tombol utama, tautan |
| `--hijau-tua` | #075535 | hover, kaki halaman, menu samping |
| `--kuning` | #FFC928 | fokus, nomor langkah, prestasi, menu panel aktif |
| `--merah` | #C92F45 | hapus dan hari Minggu saja |
| `--langit-muda` `--mint` `--kuning-muda` `--karang-muda` | | bidang warna muda, selalu berteks `--tinta` |

## 3. Huruf
**Plus Jakarta Sans** 400/600/700/800 untuk semua teks. Cadangan: `"Segoe UI", sans-serif`. Judul 800 dengan jarak huruf rapat; isi 1.0625rem dengan tinggi baris 1.7. Panjang baris teks maksimal 68ch.

## 4. Komponen
- Tombol utama hijau penuh, tombol kedua bergaris. Satu tombol utama per bagian. Fokus selalu garis kuning 3px.
- Kartu (`.catatan`) bergaris tipis tanpa bayangan. Bayangan hanya untuk yang melayang: menu tarik-turun, kartu "Hari ini", kotak masuk.
- `.sobek`: tanggal bergaya kalender untuk agenda.
- `.tengah`: halaman masuk (panel, peserta, petugas) dan halaman galat.

## 5. Tata letak
Halaman dalam: `.baris` > `.pinggir` (tanggal atau keterangan) + `.isi`. Bila `.pinggir` kosong, isi memakai lebar penuh. Artikel dan pengumuman memakai `.artikel` di tengah.

Menu: Profil (Sambutan, Visi & Misi, Guru), Kabar (Berita, Pengumuman, Agenda), Galeri, Unduhan, Kontak, dan tombol Info SPMB.

Beranda, dari atas ke bawah:
1. Nama sekolah, dua tombol, dan gambar gerbang (`_gerbang.php`) yang langitnya mengikuti jam WIB; kartu "Hari ini" membaca agenda.
2. Lima pintasan: daftar murid baru, pengumuman, agenda, unduhan, hubungi sekolah.
3. Pengumuman terbaru dan agenda terdekat.
4. Cerita dari sekolah, prestasi, visi, galeri (bila ada foto), cara mendaftar.

## 6. Gerak
Hanya bendera yang berkibar dan perubahan kecil saat disentuh tetikus. Tidak ada adegan yang menahan gulir. Semua mati bila `prefers-reduced-motion` aktif.

## 7. Jangan
1. menulis warna langsung di view, pakai variabel;
2. memakai huruf sambung, garis buku, atau motif tulisan tangan;
3. menambah pustaka animasi;
4. memakai foto murid atau guru tanpa izin;
5. mencampur bahasa Inggris di antarmuka;
6. membuat header atau footer sendiri di view, pakai `_atas` dan `_bawah`.

## 8. Responsif
- Di bawah 960px: menu menjadi satu layar penuh, beranda satu kolom.
- Di bawah 700px: keterangan pindah ke atas isi.
- Formulir PPDB dua kolom mulai 992px.
- Target sentuh minimal 44px. Tidak ada gulir mendatar.
