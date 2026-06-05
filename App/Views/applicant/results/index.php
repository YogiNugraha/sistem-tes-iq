<?php ob_start(); ?>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="m-0 font-weight-bold">Riwayat Tes Anda</h5>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover text-nowrap mb-0">
                    <thead>
                        <tr class="bg-light">
                            <th>ID</th>
                            <th>Judul Tes</th>
                            <th>Status</th>
                            <th>Skor</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $item): ?>
                        <tr>
                            <td><?= e($item['id']) ?></td>
                            <td class="font-weight-bold"><?= e($item['judul']) ?></td>
                            <td>
                                <?php if($item['status'] == 'completed'): ?>
                                    <span class="badge badge-success px-2 py-1">Selesai</span>
                                <?php else: ?>
                                    <span class="badge badge-warning px-2 py-1">Sedang Berjalan</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($item['status'] == 'completed'): ?>
                                    <span class="font-weight-bold text-primary"><?= e($item['score']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($item['waktu_mulai']) ?></td>
                            <td><?= e($item['waktu_selesai'] ?? '-') ?></td>
                            <td>
                                <?php if($item['status'] == 'completed'): ?>
                                    <a href="<?= base_url('/applicant/result/' . $item['id']) ?>" class="btn btn-outline-info btn-sm rounded-pill"><i class="fas fa-search mr-1"></i> Detail Hasil</a>
                                <?php else: ?>
                                    <a href="<?= base_url('/applicant/test/' . $item['test_id'] . '/take') ?>" class="btn btn-warning btn-sm rounded-pill"><i class="fas fa-play mr-1"></i> Lanjutkan Tes</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($results)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Anda belum pernah mengikuti tes apapun.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/applicant.php';
?>
