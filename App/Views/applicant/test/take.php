<?php ob_start(); ?>

<div class="card shadow-sm mb-4" style="position: sticky; top: 70px; z-index: 1000; border-top: 4px solid #17a2b8;">
    <div class="card-body py-2 d-flex justify-content-between align-items-center bg-light">
        <h5 class="m-0 font-weight-bold text-info"><i class="fas fa-file-alt mr-2"></i> <?= e($test['judul']) ?></h5>
        <div class="d-flex align-items-center">
            <span class="mr-3 font-weight-bold">Sisa Waktu:</span>
            <div id="timer" class="h4 m-0 font-weight-bold text-danger bg-white px-3 py-1 rounded border border-danger shadow-sm">
                --:--
            </div>
        </div>
    </div>
</div>

<form id="testForm" action="<?= base_url('/applicant/test/' . $test['id'] . '/submit') ?>" method="POST">
    
    <?php foreach ($questions as $i => $q): ?>
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="font-weight-normal"><span class="badge badge-info mr-2"><?= $i+1 ?></span> <?= nl2br(e($q['teks_pertanyaan'])) ?></h5>
            </div>
            <div class="card-body">
                <?php if ($q['tipe_pertanyaan'] == 'radio'): ?>
                    <?php foreach($q['answers'] as $a): ?>
                        <div class="custom-control custom-radio mb-2">
                            <input class="custom-control-input" type="radio" id="ans_<?= $a['id'] ?>" name="q_<?= $q['id'] ?>" value="<?= $a['id'] ?>">
                            <label class="custom-control-label font-weight-normal cursor-pointer" for="ans_<?= $a['id'] ?>" style="cursor: pointer;">
                                <?= e($a['teks_jawaban']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                <?php elseif ($q['tipe_pertanyaan'] == 'checkbox'): ?>
                    <?php foreach($q['answers'] as $a): ?>
                        <div class="custom-control custom-checkbox mb-2">
                            <input class="custom-control-input" type="checkbox" id="ans_<?= $a['id'] ?>" name="q_<?= $q['id'] ?>[]" value="<?= $a['id'] ?>">
                            <label class="custom-control-label font-weight-normal cursor-pointer" for="ans_<?= $a['id'] ?>" style="cursor: pointer;">
                                <?= e($a['teks_jawaban']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                <?php elseif ($q['tipe_pertanyaan'] == 'text'): ?>
                    <input type="text" class="form-control" name="q_<?= $q['id'] ?>" placeholder="Ketik jawaban Anda disini...">
                <?php elseif ($q['tipe_pertanyaan'] == 'textarea'): ?>
                    <textarea class="form-control" name="q_<?= $q['id'] ?>" rows="4" placeholder="Ketik jawaban Anda disini..."></textarea>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="text-center mt-5 mb-5">
        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow" id="btnSubmit">
            <i class="fas fa-check-circle mr-2"></i> Submit Jawaban
        </button>
    </div>
</form>

<?php ob_start(); ?>
<script>
$(document).ready(function() {
    let sisaDetik = <?= $sisa_detik ?>;
    let timerEl = $('#timer');
    
    function updateTimerDisplay() {
        let h = Math.floor(sisaDetik / 3600);
        let m = Math.floor((sisaDetik % 3600) / 60);
        let s = sisaDetik % 60;
        
        let text = '';
        if (h > 0) text += (h < 10 ? '0'+h : h) + ':';
        text += (m < 10 ? '0'+m : m) + ':';
        text += (s < 10 ? '0'+s : s);
        
        timerEl.text(text);
        
        // Peringatan 1 menit terakhir
        if (sisaDetik <= 60 && !timerEl.hasClass('pulsate')) {
            timerEl.addClass('pulsate');
            timerEl.css('background-color', '#ffeeba');
        }
    }
    
    let interval = setInterval(function() {
        if (sisaDetik <= 0) {
            clearInterval(interval);
            timerEl.text("Waktu Habis!");
            // Auto submit
            $('#btnSubmit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
            
            // Lakukan autosubmit via ajax
            $.ajax({
                url: '<?= base_url('/applicant/test/' . $test['id'] . '/autosubmit') ?>',
                type: 'POST',
                data: $('#testForm').serialize(),
                success: function(res) {
                    window.location.href = '<?= base_url('/applicant/result/' . $activeTest['id']) ?>';
                },
                error: function() {
                    $('#testForm')[0].submit(); // Fallback form submit
                }
            });
        } else {
            sisaDetik--;
            updateTimerDisplay();
        }
    }, 1000);
    
    updateTimerDisplay();
    
    $('#testForm').on('submit', function() {
        return confirm('Yakin ingin submit jawaban sekarang? Anda tidak bisa mengubahnya setelah ini.');
    });
});
</script>
<style>
@keyframes pulsate {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.8; }
    100% { transform: scale(1); opacity: 1; }
}
.pulsate {
    animation: pulsate 1s infinite;
}
.cursor-pointer { cursor: pointer; }
</style>
<?php 
$extra_js = ob_get_clean();
$content = ob_get_clean();
require __DIR__ . '/../../layouts/applicant.php';
?>
