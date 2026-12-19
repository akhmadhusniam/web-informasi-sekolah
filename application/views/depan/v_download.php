<?php $this->load->view('depan/_atas', array('judul' => 'Unduhan', 'pengantar' => 'Formulir, surat edaran, dan bahan belajar yang bisa disimpan atau dicetak.')); ?>

<?php foreach ($data->result() as $row): ?>
    <article class="catatan baris akan">
        <div class="pinggir"><?php echo tanggal_indo($row->file_tanggal); ?><br><?php echo html_escape(strtoupper(pathinfo((string) $row->file_data, PATHINFO_EXTENSION))); ?></div>
        <div class="isi berkas">
            <div>
                <h2><?php echo html_escape($row->file_judul); ?></h2>
                <p><?php echo cuplikan($row->file_deskripsi, 30); ?></p>
            </div>
            <a class="tombol" href="<?php echo site_url('download/get_file/' . $row->file_id); ?>" aria-label="Unduh <?php echo html_escape($row->file_judul); ?>">Unduh</a>
        </div>
    </article>
<?php endforeach; ?>
<div class="bagian rapat baris">
    <div class="pinggir"></div>
    <div class="isi">
        <?php if (!$data->num_rows()): ?>
            <p class="kosong">Belum ada berkas untuk diunduh.</p>
        <?php endif; ?>
    </div>
</div>
<?php $this->load->view('depan/_bawah'); ?>
