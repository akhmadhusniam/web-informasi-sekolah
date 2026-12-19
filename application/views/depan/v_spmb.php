<?php $this->load->view('depan/_atas', array('judul' => 'Info SPMB', 'pengantar' => 'Sistem Penerimaan Murid Baru (SPMB) adalah penerimaan siswa baru yang sebelumnya dikenal sebagai PPDB.')); ?>

<section class="catatan baris">
    <div class="pinggir"><h2 class="tgl">Jadwal</h2></div>
    <div class="isi teks">
        <p>Jadwal, syarat, dan tautan pendaftaran resmi akan diumumkan di halaman <a href="<?php echo site_url('pengumuman'); ?>">Pengumuman</a> setelah ada ketetapan dari Dinas Pendidikan Kabupaten Banyumas.</p>
    </div>
</section>
<section class="catatan baris">
    <div class="pinggir"><h2 class="tgl">Data anak</h2></div>
    <div class="isi teks">
        <p><strong>Situs ini tidak menerima pendaftaran.</strong> Mohon tidak mengirim NIK, nomor Kartu Keluarga, atau dokumen anak melalui formulir di situs ini.</p>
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
