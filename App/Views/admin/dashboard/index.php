<?php ob_start(); ?>

<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>Menu</h3>
        <p>Kelola Jenis Tes</p>
      </div>
      <div class="icon">
        <i class="fas fa-list"></i>
      </div>
      <a href="<?= base_url('/admin/test-types') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>Menu</h3>
        <p>Kelola Tes</p>
      </div>
      <div class="icon">
        <i class="fas fa-file-alt"></i>
      </div>
      <a href="<?= base_url('/admin/tests') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>Laporan</h3>
        <p>Hasil Tes</p>
      </div>
      <div class="icon">
        <i class="fas fa-chart-bar"></i>
      </div>
      <a href="<?= base_url('/admin/results') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>
