<?php ob_start(); ?>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url($action) ?>" method="POST">
            <div class="form-group">
                <label>Tipe Pertanyaan</label>
                <select name="tipe_pertanyaan" id="tipe_pertanyaan" class="form-control" required>
                    <option value="radio" <?= ($data['tipe_pertanyaan'] ?? '') == 'radio' ? 'selected' : '' ?>>Pilihan Ganda (Satu Jawaban)</option>
                    <option value="checkbox" <?= ($data['tipe_pertanyaan'] ?? '') == 'checkbox' ? 'selected' : '' ?>>Kotak Centang (Banyak Jawaban)</option>
                    <option value="text" <?= ($data['tipe_pertanyaan'] ?? '') == 'text' ? 'selected' : '' ?>>Teks Singkat</option>
                    <option value="textarea" <?= ($data['tipe_pertanyaan'] ?? '') == 'textarea' ? 'selected' : '' ?>>Paragraf (Esai)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Teks Pertanyaan</label>
                <textarea name="teks_pertanyaan" class="form-control" rows="3" required><?= e($data['teks_pertanyaan'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Poin (Jika Benar)</label>
                <input type="number" step="0.1" name="poin" class="form-control" value="<?= e($data['poin'] ?? 1) ?>" required>
            </div>
            
            <div id="answers_container" class="mt-4">
                <h5>Pilihan Jawaban (Untuk Pilihan Ganda & Checkbox)</h5>
                <p class="text-muted text-sm">Abaikan jika memilih tipe Teks/Paragraf.</p>
                <div id="answers_list">
                    <?php if(!empty($data['answers'])): ?>
                        <?php foreach($data['answers'] as $i => $a): ?>
                            <div class="input-group mb-2 answer-item">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <input type="checkbox" name="answers[<?= $i ?>][correct]" <?= $a['is_correct'] ? 'checked' : '' ?> value="1" title="Tandai sebagai jawaban benar">
                                    </div>
                                </div>
                                <input type="text" name="answers[<?= $i ?>][teks]" class="form-control" value="<?= e($a['teks_jawaban']) ?>" placeholder="Teks Jawaban">
                                <div class="input-group-append">
                                    <button class="btn btn-danger btn-remove-answer" type="button"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="input-group mb-2 answer-item">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <input type="checkbox" name="answers[0][correct]" value="1" title="Tandai sebagai jawaban benar">
                                </div>
                            </div>
                            <input type="text" name="answers[0][teks]" class="form-control" placeholder="Teks Jawaban">
                            <div class="input-group-append">
                                <button class="btn btn-danger btn-remove-answer" type="button"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" id="btn_add_answer" class="btn btn-info btn-sm mt-2"><i class="fas fa-plus"></i> Tambah Pilihan</button>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="<?= base_url('/admin/questions/' . $test['id']) ?>" class="btn btn-default">Batal</a>
        </form>
    </div>
</div>

<?php ob_start(); ?>
<script>
$(document).ready(function() {
    let answerIndex = <?= isset($data['answers']) ? count($data['answers']) : 1 ?>;
    
    function checkType() {
        let val = $('#tipe_pertanyaan').val();
        if(val == 'text' || val == 'textarea') {
            $('#answers_container').hide();
        } else {
            $('#answers_container').show();
        }
    }
    
    $('#tipe_pertanyaan').change(checkType);
    checkType();
    
    $('#btn_add_answer').click(function() {
        let html = `
            <div class="input-group mb-2 answer-item">
                <div class="input-group-prepend">
                    <div class="input-group-text">
                        <input type="checkbox" name="answers[${answerIndex}][correct]" value="1" title="Tandai sebagai jawaban benar">
                    </div>
                </div>
                <input type="text" name="answers[${answerIndex}][teks]" class="form-control" placeholder="Teks Jawaban">
                <div class="input-group-append">
                    <button class="btn btn-danger btn-remove-answer" type="button"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        `;
        $('#answers_list').append(html);
        answerIndex++;
    });
    
    $(document).on('click', '.btn-remove-answer', function() {
        $(this).closest('.answer-item').remove();
    });
});
</script>
<?php 
$extra_js = ob_get_clean();
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>
