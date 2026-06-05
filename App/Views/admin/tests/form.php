<?php ob_start(); ?>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url($action) ?>" method="POST">
            <div class="form-group">
                <label>Jenis Tes</label>
                <select name="test_type_id" class="form-control" required>
                    <option value="">-- Pilih Jenis Tes --</option>
                    <?php foreach($types as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= ($data['test_type_id'] ?? '') == $t['id'] ? 'selected' : '' ?>><?= e($t['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Judul Tes</label>
                <input type="text" name="judul" class="form-control" value="<?= e($data['judul'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Durasi (Menit)</label>
                <input type="number" name="durasi_menit" class="form-control" value="<?= e($data['durasi_menit'] ?? 60) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="<?= base_url('/admin/tests') ?>" class="btn btn-default">Batal</a>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>
