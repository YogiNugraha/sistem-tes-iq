<?php ob_start(); ?>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Calon Karyawan</th>
                    <th>Email</th>
                    <th>Judul Tes</th>
                    <th>Status</th>
                    <th>Skor</th>
                    <th>Waktu Mulai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $item): ?>
                <tr>
                    <td><?= e($item['id']) ?></td>
                    <td><?= e($item['nama']) ?></td>
                    <td><?= e($item['email']) ?></td>
                    <td><?= e($item['judul']) ?></td>
                    <td>
                        <?php if($item['status'] == 'completed'): ?>
                            <span class="badge badge-success">Selesai</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Sedang Mengerjakan</span>
                        <?php endif; ?>
                    </td>
                    <td><b><?= e($item['score']) ?></b></td>
                    <td><?= e($item['waktu_mulai']) ?></td>
                    <td>
                        <a href="<?= base_url('/admin/results/view/' . $item['id']) ?>" class="btn btn-info btn-sm">Detail Jawaban</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($results)): ?>
                <tr>
                    <td colspan="8" class="text-center">Belum ada data hasil tes.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>
