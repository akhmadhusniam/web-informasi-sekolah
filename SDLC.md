# SDLC: Water-Scrum-Fall

Papan kendali proyek. Perbarui di akhir setiap sprint.

**Posisi per 23 Desember 2026: fase 2 (Scrum), Sprint 3 selesai, berikutnya Sprint 4. Fase 1 belum disahkan sekolah, fase 3 belum dimulai.**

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

Backlog, urut prioritas:
1. Uji panel admin dan PPDB dari awal sampai akhir dengan login sungguhan
2. Prestasi bisa diubah dari panel (sekarang tertulis di `v_home.php`)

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
