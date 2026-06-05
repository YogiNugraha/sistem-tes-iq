<?php ob_start(); ?>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url($action) ?>" method="POST">
            <div class="form-group">
                <label>Nama Jenis Tes</label>
                <input type="text" name="nama" class="form-control" value="<?= e($data['nama'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= e($data['deskripsi'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="<?= base_url('/admin/test-types') ?>" class="btn btn-default">Batal</a>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>
