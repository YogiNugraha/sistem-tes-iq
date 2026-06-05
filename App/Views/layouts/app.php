<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= isset($title) ? e($title) . ' - Laramu' : 'Laramu Framework' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6f9;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            height: 60px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            color: #fff;
            font-weight: 700;
            font-size: 1.3rem;
            text-decoration: none;
        }
        .navbar-nav {
            list-style: none;
            display: flex;
            gap: 0.5rem;
            margin-left: auto;
        }
        .navbar-nav a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 0.9rem;
        }
        .navbar-nav a:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }
        /* Main Content */
        .content-wrapper {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }
        /* Card */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .card-header {
            padding: 1rem 1.5rem;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
            font-weight: 600;
        }
        .card-body { padding: 1.5rem; }
        /* Buttons */
        .btn {
            display: inline-block;
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .btn-primary { background: #667eea; color: #fff; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-warning { background: #ffc107; color: #333; }
        .btn-danger  { background: #dc3545; color: #fff; }
        .btn-sm { padding: 0.35rem 0.8rem; font-size: 0.8rem; }
        /* Table */
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #eee; }
        .table th { background: #f8f9fa; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; color: #666; }
        .table tr:hover { background: #f8f9fa; }
        /* Forms */
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.3rem; font-weight: 500; font-size: 0.9rem; }
        .form-control {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: border-color 0.2s;
        }
        .form-control:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.15); }
        /* Alert */
        .alert { padding: 0.8rem 1.2rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger  { background: #f8d7da; color: #721c24; }
        .alert-warning { background: #fff3cd; color: #856404; }
        /* Footer */
        .footer {
            text-align: center;
            padding: 1rem;
            font-size: 0.85rem;
            color: #999;
            border-top: 1px solid #eee;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="/" class="navbar-brand"><i class="fas fa-rocket"></i> Laramu</a>
        <ul class="navbar-nav">
            <?php if (isset($_SESSION['ses_user'])): ?>
                <li><a href="/dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="/logout"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
            <?php else: ?>
                <li><a href="/login"><i class="fas fa-sign-in-alt"></i> Masuk</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Content -->
    <div class="content-wrapper">
        <?php if (isset($content)) { echo $content; } ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <strong>&copy; <?= date('Y') ?> <a href="/" style="color:#667eea;text-decoration:none;">Laramu Framework</a>.</strong> All rights reserved.
    </footer>
</body>
</html>
