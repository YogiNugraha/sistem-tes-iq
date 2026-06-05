<?php ob_start(); ?>

<div class="row">
    <?php foreach ($tests as $t): ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h4 class="card-title text-primary font-weight-bold mb-2"><?= e($t['judul']) ?></h4>
                <h6 class="card-subtitle mb-2 text-muted"><?= e($t['type_name']) ?></h6>
                <p class="card-text mt-3">
                    <i class="far fa-clock"></i> Durasi: <?= e($t['durasi_menit']) ?> Menit
                </p>
                <p class="text-sm text-muted">Persiapkan diri Anda sebelum memulai tes ini. Waktu akan berjalan secara otomatis.</p>
            </div>
            <div class="card-footer bg-white border-top-0">
                <a href="<?= base_url('/applicant/test/' . $t['id']) ?>" class="btn btn-success btn-block rounded-pill font-weight-bold shadow-sm" onclick="return confirm('Apakah Anda siap memulai tes ini?')">Mulai Tes <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if(empty($tests)): ?>
    <div class="col-12">
        <div class="alert alert-info">Belum ada tes yang tersedia saat ini.</div>
    </div>
    <?php endif; ?>
</div>

<style>
/* Custom styling for applicant dashboard */
.card-title { font-size: 1.25rem; }
.btn-success { background-color: #28a745; border-color: #28a745; }
.btn-success:hover { background-color: #218838; border-color: #1e7e34; }
.shadow-sm { box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important; }
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/applicant.php';
?>
