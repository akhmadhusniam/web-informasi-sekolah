<?php $this->load->view('depan/_atas', array('judul' => 'Info SPMB', 'pengantar' => 'Sistem Penerimaan Murid Baru (SPMB) adalah penerimaan siswa baru yang sebelumnya dikenal sebagai PPDB.')); ?>

<section class="catatan baris">
    <div class="pinggir"><h2 class="tgl">Jadwal</h2></div>
    <div class="isi teks">
        <p>Jadwal dan syarat pendaftaran diumumkan di halaman <a href="<?php echo site_url('pengumuman'); ?>">Pengumuman</a> setelah ada ketetapan dari Dinas Pendidikan Kabupaten Banyumas.</p>
    </div>
</section>
<section class="catatan baris">
    <div class="pinggir"><h2 class="tgl">Daftar online</h2></div>
    <div class="isi teks">
        <p>Pendaftaran murid baru dilakukan lewat formulir PPDB online. Siapkan NISN, NIK, nomor Kartu Keluarga, dan data orang tua atau wali.</p>
        <p>Setelah mendaftar, Anda mendapat kode pendaftaran. Catat kode itu: masuk kembali dengan NISN dan kode tersebut untuk melengkapi data orang tua dan mencetak kartu peserta. Jika kode hilang, minta kode baru ke sekolah.</p>
        <p>Data anak hanya dikirim lewat formulir pendaftaran, jangan lewat formulir Kontak.</p>
        <div class="aksi"><a class="tombol" href="<?php echo base_url('PPDB_SD-master/view/halaman/daftarSiswa.php'); ?>">Daftar online</a> <a class="tautan" href="<?php echo base_url('PPDB_SD-master/view/halaman/login.php'); ?>">Sudah mendaftar? Masuk</a></div>
    </div>
</section>
<section class="catatan baris">
    <div class="pinggir"><h2 class="tgl">Bertanya</h2></div>
    <div class="isi teks">
        <p>Ada pertanyaan? Silakan hubungi sekolah atau Dinas Pendidikan Kabupaten Banyumas.</p>
        <div class="aksi"><a class="tombol" href="<?php echo site_url('contact'); ?>">Hubungi sekolah</a></div>
    </div>
</section>
<div class="bagian rapat"></div>
<?php $this->load->view('depan/_bawah'); ?>
