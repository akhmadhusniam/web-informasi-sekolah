<?php $this->load->view('depan/_atas', array('judul' => 'Visi & Misi', 'bagian' => 'Profil')); ?>

<section class="baris">
    <div class="pinggir"><h2 class="tgl">Visi</h2></div>
    <div class="isi"><p class="tulis kalimat-visi"><?php echo html_escape($this->config->item('visi')); ?></p></div>
</section>
<?php if ($this->config->item('misi')): ?>
    <section class="bagian baris">
        <div class="pinggir"><h2 class="tgl">Misi</h2></div>
        <div class="isi">
            <ol class="misi">
                <?php foreach ($this->config->item('misi') as $butir): ?>
                    <li><?php echo html_escape($butir); ?></li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>
<?php endif; ?>
<?php $this->load->view('depan/_bawah'); ?>
