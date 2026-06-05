<?php ob_start(); ?>

<a href="<?= base_url('/admin/tests/create') ?>" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Tes
</a>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Tes</th>
                    <th>Jenis Tes</th>
                    <th>Durasi (Menit)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tests as $item): ?>
                <tr>
                    <td><?= e($item['id']) ?></td>
                    <td><?= e($item['judul']) ?></td>
                    <td><?= e($item['type_name']) ?></td>
                    <td><?= e($item['durasi_menit']) ?></td>
                    <td>
                        <a href="<?= base_url('/admin/questions/' . $item['id']) ?>" class="btn btn-info btn-sm">Kelola Soal</a>
                        <a href="<?= base_url('/admin/tests/edit/' . $item['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= base_url('/admin/tests/delete/' . $item['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($tests)): ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data.</td>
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
