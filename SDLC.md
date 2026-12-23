# SDLC: Water-Scrum-Fall

Papan kendali proyek. Perbarui di akhir setiap sprint.

**Posisi per 23 Desember 2026: fase 2 (Scrum), Sprint 5 selesai, menunggu pengesahan sekolah. Fase 1 belum disahkan sekolah, fase 3 belum dimulai.**

## Fase 1. Water: kebutuhan dan rancangan
Kebutuhan di bawah disusun dari fitur yang sudah ada, bukan dari dokumen sekolah, jadi perlu disahkan.

| Pengguna | Kebutuhan |
|---|---|
| Orang tua | membaca pengumuman, agenda, dan berita; mengunduh berkas; mengirim pesan |
| Calon pendaftar | membaca Info SPMB, mendaftar online, melengkapi data, mencetak kartu |
| Admin sekolah | mengelola semua isi situs, pesan masuk, dan akun |
| Petugas PPDB | mengelola data siswa dan orang tua |

- [x] Rancangan tampilan (`DESIGN.md`)
- [ ] Daftar kebutuhan disahkan sekolah
- [ ] Teks visi dan misi disetujui kepala sekolah (`application/config/visi_misi.php`)
- [ ] Izin foto guru dan siswa

## Fase 2. Scrum: pembangunan
Satu sprint = satu minggu. Selesai berarti: dicoba di localhost, uji otomatis lulus, dan sudah di-commit.

Sprint 1 dan 2 dikelompokkan belakangan dari riwayat git.

| Sprint | Isi | Status |
|---|---|---|
| 1 (19 Des) | Desain "Buku Tulis", perbaikan panel | selesai |
| 2 (21-22 Des) | Keamanan PPDB, aksesibilitas, sitemap, perapian | selesai |
| 3 (23 Des) | Halaman pengumuman, telepon di Pesan masuk, beranda baru, waktu WIB | selesai |
| 4 (23 Des) | Uji panel dan PPDB dari awal sampai akhir (216 pemeriksaan lulus), prestasi dari panel, isian PPDB tidak terpotong | selesai |
| 5 (23 Des) | Rancangan ulang tampilan "Ceria dan modern" untuk situs, panel, dan PPDB; 216 pemeriksaan lulus lagi | selesai |

Backlog, urut prioritas:
1. Foto di bagian prestasi beranda bisa diganti dari panel

## Fase 3. Fall: uji akhir dan rilis
Dimulai setelah fase 1 disahkan dan backlog wajib selesai. Hosting ditunda sampai pemilik proyek memintanya.

- [ ] Uji terima oleh guru atau admin sekolah
- [ ] Uji di HP sungguhan
- [ ] Isi contoh dibuang (`php tools/isi_contoh.php hapus`) dan diganti isi asli
- [ ] Data guru, galeri, dan berkas unduhan diisi
- [ ] Data pendaftar PPDB diperiksa: asli atau percobaan
- [ ] Pemeriksaan keamanan akhir dan kata sandi admin yang kuat
- [ ] Cadangan database dicoba dipulihkan
- [ ] `produksi.php` diisi, HTTPS aktif, situs tayang
