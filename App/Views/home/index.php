<?php ob_start(); ?>

<div class="card" style="margin-top: 2rem;">
    <div class="card-body" style="text-align: center; padding: 4rem 2rem;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">🚀 <?= e($title) ?></h1>
        <p style="font-size: 1.1rem; color: #666; margin-bottom: 2rem;">
            <strong>Laramu Framework</strong> sudah siap digunakan.<br>
            Framework PHP MVC ringan, tanpa Composer, siap untuk proyek Anda berikutnya.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="https://github.com/YogiNugraha" class="btn btn-primary" target="_blank">
                <i class="fab fa-github"></i> GitHub
            </a>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
    <div class="card">
        <div class="card-body">
            <h3 style="margin-bottom: 0.5rem;"><i class="fas fa-route" style="color: #667eea;"></i> Router</h3>
            <p style="color: #666; font-size: 0.9rem;">
                Sistem routing dengan parameter dinamis <code>{id}</code>, middleware, dan dukungan GET/POST.
            </p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h3 style="margin-bottom: 0.5rem;"><i class="fas fa-database" style="color: #28a745;"></i> Database</h3>
            <p style="color: #666; font-size: 0.9rem;">
                PDO Singleton dengan parameterized queries. Aman dari SQL Injection secara bawaan.
            </p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h3 style="margin-bottom: 0.5rem;"><i class="fas fa-shield-alt" style="color: #dc3545;"></i> Middleware</h3>
            <p style="color: #666; font-size: 0.9rem;">
                Lapisan keamanan yang bisa diterapkan per-rute. Cukup tambahkan <code>['auth']</code> pada route.
            </p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
