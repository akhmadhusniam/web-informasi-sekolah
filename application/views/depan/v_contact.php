<?php $this->load->view('depan/_atas', array('judul' => 'Kontak', 'pengantar' => 'Tulis pesan di bawah, telepon, atau datang langsung ke sekolah.')); ?>

<section class="baris">
    <div class="pinggir"><h2 class="tgl">Pesan</h2></div>
    <div class="isi">
        <?php if ($this->session->flashdata('msg')): ?>
            <div class="alert" role="status">Pesan Anda sudah terkirim. Terima kasih sudah menghubungi kami.</div>
        <?php elseif ($gagal = $this->session->flashdata('gagal')): ?>
            <div class="alert" role="alert"><?php echo html_escape($gagal); ?></div>
        <?php endif; ?>
        <form class="isian" action="<?php echo site_url('contact/kirim_pesan'); ?>" method="post">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            <label>Nama <input type="text" name="xnama" maxlength="40" autocomplete="name" required></label>
            <label>Email <input type="email" name="xemail" maxlength="60" autocomplete="email" required></label>
            <label>Nomor telepon <input type="tel" name="xphone" maxlength="20" autocomplete="tel" required></label>
            <label>Pesan <textarea name="xmessage" maxlength="5000" required></textarea></label>
            <button class="tombol" type="submit">Kirim pesan</button>
        </form>
    </div>
</section>
<section class="bagian baris">
    <div class="pinggir"><h2 class="tgl">Langsung</h2></div>
    <div class="isi">
        <dl class="fakta fakta-besar">
            <dt>Telepon</dt><dd><a href="tel:+62281633710">0281-633710</a></dd>
            <dt>Email</dt><dd><a href="mailto:sdsumampir1@gmail.com">sdsumampir1@gmail.com</a></dd>
            <dt>Alamat</dt><dd>Jl. Riyanto No. 10, Sumampir, Purwokerto Utara, Banyumas</dd>
        </dl>
        <div class="aksi"><a class="tombol tombol-garis" href="https://www.google.com/maps/search/?api=1&amp;query=SD+Negeri+1+Sumampir+Purwokerto+Utara">Buka di Google Maps</a></div>
    </div>
</section>
<?php $this->load->view('depan/_bawah'); ?>
