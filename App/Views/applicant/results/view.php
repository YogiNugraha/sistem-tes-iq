<?php ob_start(); ?>

<div class="mb-4">
    <a href="<?= base_url('/applicant/results') ?>" class="btn btn-outline-secondary rounded-pill"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Riwayat</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0 text-center mb-4">
            <div class="card-body py-5">
                <i class="fas fa-trophy fa-4x text-warning mb-3"></i>
                <h3 class="font-weight-bold text-dark">Hasil Tes Anda</h3>
                <h4 class="text-muted"><?= e($test['judul']) ?></h4>
                <div class="mt-4">
                    <span class="display-3 font-weight-bold text-success"><?= e($userTest['score']) ?></span>
                    <p class="text-muted mt-2">Poin yang Berhasil Dikumpulkan</p>
                </div>
            </div>
            <div class="card-footer bg-light text-muted d-flex justify-content-between px-5 py-3">
                <span><i class="far fa-clock mr-1"></i> Selesai: <?= e($userTest['waktu_selesai']) ?></span>
                <span><i class="fas fa-info-circle mr-1"></i> Status: <span class="badge badge-success">Completed</span></span>
            </div>
        </div>
        
        <div class="alert alert-info shadow-sm">
            <i class="fas fa-info-circle mr-2"></i> Terima kasih telah mengikuti tes ini. Hasil lengkap Anda telah disimpan dan akan ditinjau lebih lanjut oleh tim penyeleksi.
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/applicant.php';
?>
