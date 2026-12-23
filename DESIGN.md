# Desain Situs SD Negeri 1 Sumampir: "Buku Tulis"

Sumber kebenaran token dan komponen: `theme/css/situs.css` (publik) dan `assets/dist/css/panel.css` (panel admin). Dokumen ini menjelaskan alasannya.

## 1. Tema dan suasana
Setiap halaman adalah selembar buku latihan menulis halus-kasar: garis biru tipis, satu garis tepi merah, dan tinta pulpen biru. Kata kunci: rapi, hangat, jujur, sekolah negeri. Garis tepi bukan hiasan; kolom di kirinya selalu berisi keterangan (tanggal, kategori, bagian), isi selalu di kanannya.

## 2. Warna dan peran
| Variabel | Nilai | RGB | Peran |
|---|---|---|---|
| `--kertas` | #FCFDFB | 252 253 251 | latar |
| `--kertas-teduh` | #EEF4F2 | 238 244 242 | blok sekunder |
| `--garis` | #BCD6E2 | 188 214 226 | garis buku, pemisah |
| `--tepi` | #D5344A | 213 52 74 | garis tepi, peringatan |
| `--tinta` | #17265F | 23 38 95 | teks, tombol utama |
| `--tinta-lembut` | #4C5A86 | 76 90 134 | keterangan (kontras 6,6:1) |
| `--hijau` | #0D6443 | 13 100 67 | tembok sekolah: hover, sampul, sidebar |
| `--hijau-tua` | #084A31 | 8 74 49 | sampul gelap |
| `--kuning` | #F4C430 | 244 196 48 | papan nama: fokus, penanda |

## 3. Huruf
- **Playwrite ID** 400: model tulisan tegak bersambung SD Indonesia. Hanya H1, H2, dan visi.
- **Andika** 400/700: dirancang untuk pembaca pemula. Semua teks lain. Cadangan: `"Trebuchet MS", sans-serif`.
- URL: `https://fonts.googleapis.com/css2?family=Andika:wght@400;700&family=Playwrite+ID&display=swap`
- Satuan garis `u = 0.49em` Playwrite: tinggi x = 1u, huruf besar = 3u, ekor = 2u. Satu baris = 5u, sehingga tulisan selalu duduk di garisnya.
- H1 halaman `clamp(2rem, 5vw, 3.75rem)`, H2 `clamp(1.6rem, 3vw, 2.4rem)`, H3 1.25rem, isi 1.0625rem dengan tinggi baris 1.75.
- Tanpa gradasi dan bayangan pada teks. Jangan memakai Playwrite untuk paragraf, judul berita, tombol, atau huruf besar semua.

## 4. Komponen dan keadaan
| Komponen | Biasa | Hover | Aktif | Fokus | Nonaktif |
|---|---|---|---|---|---|
| Tombol utama | tinta, teks putih | hijau | turun 1px | garis luar kuning 3px | opasitas 50% |
| Tombol garis | garis tinta | latar teduh | turun 1px | sama | sama |
| Tautan isi | garis bawah tipis | garis tebal tertulis dari kiri | - | sama | - |
| Menu | teks tinta | garis bawah merah | garis bawah merah menetap (`aria-current`) | sama | - |
| Kolom isian | garis bawah tinta | latar teduh | - | garis luar kuning | opasitas 50% |
| Catatan (pengumuman, agenda, berita) | garis biru bawah | judul bergaris bawah | - | sama | - |

## 5. Tata letak
Kisi dua kolom: `--batas` (keterangan) dan isi. Semua halaman memakai kelas `.baris` > `.pinggir` + `.isi`. Panjang baris teks maksimal 68ch. Jarak antarbagian `clamp(4rem, 9vw, 8rem)`.

Menu: Profil (Sambutan, Visi & Misi, Guru), Kabar (Berita, Pengumuman, Agenda), Galeri, Unduhan, Kontak, Info SPMB.

Beranda, dari atas ke bawah:
1. **Gerbang**: gambar SVG gerbang sekolah dan Gunung Slamet (`_gerbang.php`), bukan foto stok. Langit mengikuti jam WIB (`.pagi .siang .sore .malam`). Kartu "Hari ini" membaca agenda.
2. **Pengumuman dan agenda**: pengumuman terbaru paling besar; tanggal agenda berupa lembar kalender sobek (`.sobek`), hari Minggu merah.
3. **Cerita**: satu berita besar, tiga berita kecil.
4. **Piala**: bidang kuning papan nama.
5. **Papan tulis**: visi sekolah, berbingkai kayu.
6. **Mau sekolah di sini?**: langkah SPMB dan foto gerbang aslinya.

## 6. Kedalaman
Kertas itu datar. Satu-satunya bayangan ada pada foto yang ditempel dan menu tarik-turun.

## 7. Gerak (L3)
Tanpa pustaka; CSS + `theme/js/situs.js`.
- Beranda: judul tertulis dari kiri, lalu gerbang terbuka dan pengunjung masuk ke halaman kabar saat menggulir (pin-scrub, desktop). Di ponsel gerbang terbuka sendiri.
- Antarhalaman: lembar bergeser (`@view-transition`).
- Kejutan kecil: dengan tetikus, pengunjung bisa mencoret papan tulis (bagian visi) dengan kapur.
- WebGL sengaja tidak dipakai: banyak orang tua membuka situs dari ponsel murah.
- Semua gerak mati bila `prefers-reduced-motion` atau mode hemat data aktif, dan isi tetap terbaca tanpa JavaScript.

## 8. Boleh dan jangan
Boleh: menaruh tanggal di garis tepi; membiarkan ruang kosong; menulis ajakan dengan kata kerja ("Unduh", "Kirim pesan").

Jangan:
1. menulis warna langsung di view, pakai variabel;
2. memakai kartu bersudut bulat dengan bayangan;
3. menaruh teks isi di atas garis buku;
4. menambah pustaka animasi;
5. memakai foto murid tanpa izin orang tua;
6. memakai merah untuk hal selain garis tepi, menu aktif, peringatan, hari Minggu di kalender, dan bendera;
7. mencampur bahasa Inggris di antarmuka;
8. membuat header atau footer sendiri di view, pakai `_atas` dan `_bawah`.

## 9. Responsif
- Di atas 900px: dua kolom penuh dan adegan menetap.
- Di bawah 900px: kolom keterangan pindah ke atas isi, garis tepi bergeser ke 0.9rem, menu menjadi satu layar penuh, adegan pembuka tidak menetap.
- Target sentuh minimal 44px. Tidak ada gulir mendatar.
