<?php $this->load->view('depan/_atas', array('judul' => 'Sambutan', 'bagian' => 'Profil')); ?>

<div class="bagian rapat baris">
    <div class="pinggir"></div>
    <div class="isi bergambar">
        <div class="teks">
            <p>Assalamu'alaikum wr. wb.</p>
            <p>Puji syukur kepada Allah SWT, Tuhan Yang Maha Esa, yang telah memberikan rahmat dan anugerah-Nya sehingga website SD N 1 Sumampir ini dapat hadir di dunia pendidikan. Melalui layanan internet selama 24 jam, salah satu tujuan website ini adalah menjawab setiap kebutuhan informasi dengan memanfaatkan sarana teknologi informasi yang ada.</p>
            <p>Semoga website ini dapat membantu dan bermanfaat, terutama untuk informasi yang berhubungan dengan pendidikan, ilmu pengetahuan, dan informasi seputar sekolah.</p>
            <p>Akhirnya, kami mengharapkan masukan dari berbagai pihak agar kami terus belajar dan memperbarui diri, sehingga tampilan, isi, dan mutu website akan terus berkembang dan lebih baik. Terima kasih atas kerja samanya. Maju terus untuk mencapai cita-cita yang lebih baik lagi.</p>
            <p>Wassalamu'alaikum wr. wb.</p>
        </div>
        <?php if (is_file(FCPATH . 'theme/images/kepsek.jpg')): // foto orang: tidak ikut git sampai ada izin, jadi bisa tidak ada di server ?>
        <img class="akan tegak" src="<?php echo base_url('theme/images/kepsek.jpg'); ?>" width="300" height="400" alt="Kepala sekolah di ruang kerjanya">
        <?php endif; ?>
    </div>
</div>
<?php $this->load->view('depan/_bawah'); ?>
