<?php $this->load->view('depan/_atas', array('judul' => 'Agenda', 'bagian' => 'Kabar', 'pengantar' => 'Jadwal kegiatan sekolah, dimulai dari yang paling dekat.')); ?>

<?php $kelompok = NULL;
foreach ($data->result() as $row): ?>
    <?php if ($row->lewat !== $kelompok): $kelompok = $row->lewat; ?>
        <div class="baris judul-kelompok-baris">
            <div class="pinggir"></div>
            <h2 class="isi judul-kelompok"><?php echo $row->lewat ? 'Sudah lewat' : 'Akan datang'; ?></h2>
        </div>
    <?php endif; ?>
    <article class="catatan baris akan<?php echo $row->lewat ? ' lewat' : ''; ?>" id="a<?php echo $row->agenda_id; ?>">
        <div class="pinggir"><span class="tgl"><?php echo rentang_indo($row->agenda_mulai, $row->agenda_selesai); ?></span></div>
        <div class="isi">
            <h3><?php echo html_escape($row->agenda_nama); ?></h3>
            <div class="teks"><p><?php echo paragraf($row->agenda_deskripsi); ?></p></div>
            <dl class="fakta">
                <?php foreach (array('Waktu' => $row->agenda_waktu, 'Tempat' => $row->agenda_tempat, 'Catatan' => $row->agenda_keterangan) as $label => $nilai): if (!$nilai) continue; ?>
                    <dt><?php echo $label; ?></dt><dd><?php echo html_escape($nilai); ?></dd>
                <?php endforeach; ?>
            </dl>
        </div>
    </article>
<?php endforeach; ?>
<div class="bagian rapat baris">
    <div class="pinggir"></div>
    <div class="isi">
        <?php if (!$data->num_rows()): ?>
            <p class="kosong">Belum ada kegiatan yang dijadwalkan.</p>
        <?php endif; ?>
        <?php echo $page; ?>
    </div>
</div>
<?php $this->load->view('depan/_bawah'); ?>
