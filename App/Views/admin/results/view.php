<?php ob_start(); ?>

<div class="mb-3">
    <a href="<?= base_url('/admin/results') ?>" class="btn btn-default"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Info Tes</div>
            <div class="card-body">
                <p><b>Nama:</b> <?= e($userTest['nama']) ?></p>
                <p><b>Email:</b> <?= e($userTest['email']) ?></p>
                <p><b>Tes:</b> <?= e($userTest['judul']) ?></p>
                <p><b>Status:</b> <?= e($userTest['status']) ?></p>
                <p><b>Waktu Mulai:</b> <?= e($userTest['waktu_mulai']) ?></p>
                <p><b>Waktu Selesai:</b> <?= e($userTest['waktu_selesai'] ?? '-') ?></p>
                <h3 class="text-primary mt-3">Total Skor: <?= e($userTest['score']) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Detail Jawaban</div>
            <div class="card-body">
                <?php foreach($questions as $i => $q): ?>
                    <div class="mb-4 pb-3 border-bottom">
                        <h5><?= ($i+1) . '. ' . nl2br(e($q['teks_pertanyaan'])) ?></h5>
                        <div class="text-muted text-sm mb-2">Tipe: <?= e($q['tipe_pertanyaan']) ?> | Poin Max: <?= e($q['poin']) ?></div>
                        
                        <?php 
                        $user_answer_ids = array_column($q['user_answers'], 'answer_id');
                        $user_answer_texts = array_column($q['user_answers'], 'jawaban_teks');
                        ?>

                        <?php if($q['tipe_pertanyaan'] == 'text' || $q['tipe_pertanyaan'] == 'textarea'): ?>
                            <div class="bg-light p-2 rounded">
                                <b>Jawaban User:</b><br>
                                <?= !empty($user_answer_texts[0]) ? nl2br(e($user_answer_texts[0])) : '<i>Kosong</i>' ?>
                            </div>
                        <?php else: ?>
                            <ul class="list-unstyled">
                                <?php foreach($q['answers'] as $a): ?>
                                    <?php 
                                        $selected = in_array($a['id'], $user_answer_ids);
                                        $icon = '';
                                        $class = '';
                                        if ($selected && $a['is_correct']) {
                                            $icon = '<i class="fas fa-check-circle text-success"></i>';
                                            $class = 'font-weight-bold text-success';
                                        } else if ($selected && !$a['is_correct']) {
                                            $icon = '<i class="fas fa-times-circle text-danger"></i>';
                                            $class = 'text-danger';
                                        } else if (!$selected && $a['is_correct']) {
                                            $icon = '<i class="fas fa-check text-success"></i>'; // Seharusnya ini jawabannya
                                            $class = 'text-success';
                                        } else {
                                            $icon = '<i class="far fa-circle text-muted"></i>';
                                        }
                                    ?>
                                    <li class="<?= $class ?>">
                                        <?= $icon ?> <?= e($a['teks_jawaban']) ?>
                                        <?= $selected ? ' <span class="badge badge-secondary">Dipilih</span>' : '' ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>
