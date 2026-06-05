<?php ob_start(); ?>

<a href="<?= base_url('/admin/test-types/create') ?>" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Jenis Tes
</a>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($types as $item): ?>
                <tr>
                    <td><?= e($item['id']) ?></td>
                    <td><?= e($item['nama']) ?></td>
                    <td><?= e($item['deskripsi']) ?></td>
                    <td>
                        <a href="<?= base_url('/admin/test-types/edit/' . $item['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= base_url('/admin/test-types/delete/' . $item['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($types)): ?>
                <tr>
                    <td colspan="4" class="text-center">Belum ada data.</td>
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
