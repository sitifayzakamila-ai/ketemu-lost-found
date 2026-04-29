<?php 
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helpers.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KETEMU — Lost & Found Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --navy: #1B2C5C; --amber: #F2A93B; }
        body { background: #f8f9fa; font-family: sans-serif; }
        .navbar { background-color: var(--navy); }
        .btn-amber { background-color: var(--amber); color: white; border: none; }
        .points-badge { border: 1px solid var(--amber); color: var(--amber); padding: 2px 8px; border-radius: 4px; font-weight: bold; font-size: 0.8rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-search"></i> KETEMU</a>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="list_barang.php">Daftar Laporan</a></li>
                <?php if (user_aktif()): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex align-items-center gap-3">
                <?php if (user_aktif()): ?>
                    <div class="points-badge">150 Poin</div>
                    <span class="text-white small"><?= htmlspecialchars(nama_user()) ?></span>
                    <a href="lapor.php" class="btn btn-sm btn-amber">Lapor</a>
                    <a href="logout.php" class="btn btn-sm btn-outline-light">Keluar</a>
                <?php else: ?>
                    <a href="login.php" class="text-white text-decoration-none small">Masuk</a>
                    <a href="register.php" class="btn btn-sm btn-amber">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main class="container">
<?php tampil_flash(); ?>