<?php ob_start(); ?>

<div class="mb-3">
    <a href="<?= base_url('/admin/tests') ?>" class="btn btn-default"><i class="fas fa-arrow-left"></i> Kembali ke Tes</a>
    <a href="<?= base_url('/admin/questions/' . $test['id'] . '/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Pertanyaan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php foreach ($questions as $i => $q): ?>
            <div class="border-bottom mb-3 pb-3">
                <h5><?= ($i+1) . '. ' . nl2br(e($q['teks_pertanyaan'])) ?> 
                    <span class="badge badge-info"><?= e($q['tipe_pertanyaan']) ?></span>
                    <span class="badge badge-success">Poin: <?= e($q['poin']) ?></span>
                </h5>
                
                <?php if (!empty($q['answers'])): ?>
                    <ul class="list-unstyled ml-4">
                        <?php foreach($q['answers'] as $a): ?>
                            <li>
                                <?php if($a['is_correct']): ?>
                                    <i class="fas fa-check text-success"></i>
                                <?php else: ?>
                                    <i class="fas fa-times text-danger"></i>
                                <?php endif; ?>
                                <?= e($a['teks_jawaban']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                
                <div class="mt-2">
                    <a href="<?= base_url('/admin/questions/' . $test['id'] . '/edit/' . $q['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= base_url('/admin/questions/' . $test['id'] . '/delete/' . $q['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus pertanyaan ini?')">Hapus</a>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if(empty($questions)): ?>
            <p class="text-center">Belum ada pertanyaan untuk tes ini.</p>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>
