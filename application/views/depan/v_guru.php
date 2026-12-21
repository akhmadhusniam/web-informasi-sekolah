<?php $this->load->view('depan/_atas', array('judul' => 'Guru', 'bagian' => 'Profil', 'pengantar' => 'Para guru yang mendampingi anak-anak belajar setiap hari.')); ?>

<div class="bagian rapat baris">
    <div class="pinggir"></div>
    <div class="isi">
        <?php if (is_file(FCPATH . 'theme/images/profilguru-1200.jpg')): // foto orang: tidak ikut git sampai ada izin, jadi bisa tidak ada di server ?>
        <figure class="sampul akan"><img src="<?php echo base_url('theme/images/profilguru-1200.jpg'); ?>" width="1200" height="900" alt="Para guru SD Negeri 1 Sumampir berfoto bersama"></figure>
        <?php endif; ?>
        <ul class="guru">
            <?php foreach ($data->result() as $row): ?>
                <li class="akan">
                    <img src="<?php echo base_url('assets/images/' . ($row->guru_photo ?: 'blank.png')); ?>" loading="lazy" alt="">
                    <strong><?php echo html_escape($row->guru_nama); ?></strong>
                    <?php echo html_escape($row->guru_mapel); ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if (!$data->num_rows()): ?>
            <p class="kosong">Daftar guru sedang disiapkan.</p>
        <?php endif; ?>
        <?php echo $page; ?>
    </div>
</div>
<?php $this->load->view('depan/_bawah'); ?>
