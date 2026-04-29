<?php 
$judul_halaman = "Beranda";
require __DIR__ . '/templates/header.php'; 

try {
    $t_hilang = $pdo->query("SELECT COUNT(*) FROM laporan WHERE jenis='hilang' AND status='aktif'")->fetchColumn();
    $t_temuan = $pdo->query("SELECT COUNT(*) FROM laporan WHERE jenis='temuan' AND status='aktif'")->fetchColumn();
    $t_user   = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (PDOException $e) {
    $t_hilang = 0; $t_temuan = 0; $t_user = 0;
}
?>

<div class="p-5 mb-4 bg-white border rounded-3 text-center shadow-sm">
    <div class="container-fluid py-3">
        <h1 class="display-5 fw-bold" style="color: var(--navy);">KETEMU <i class="bi bi-search"></i></h1>
        <p class="col-md-8 fs-5 text-muted mx-auto">
            Platform Lost &amp; Found sederhana untuk warga kampus.
            Laporkan barang hilang atau temuan di area lingkungan kampus.
        </p>
        <div class="mt-4">
            <?php if (!user_aktif()): ?>
                <a href="register.php" class="btn btn-amber btn-lg px-4 me-2 shadow-sm">Daftar Sekarang</a>
                <a href="list_barang.php" class="btn btn-outline-dark btn-lg px-4">Lihat Laporan</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn btn-outline-dark btn-lg px-4 me-2">Dashboard Saya</a>
                <a href="lapor.php" class="btn btn-amber btn-lg px-4 shadow-sm">+ Buat Laporan</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row text-center g-3">
    <div class="col-md-4">
        <div class="border p-3 rounded bg-white shadow-sm">
            <h3 class="text-danger fw-bold m-0"><?= $t_hilang ?></h3>
            <small class="text-muted fw-bold">BARANG HILANG</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="border p-3 rounded bg-white shadow-sm">
            <h3 class="text-success fw-bold m-0"><?= $t_temuan ?></h3>
            <small class="text-muted fw-bold">BARANG TEMUAN</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="border p-3 rounded bg-white shadow-sm">
            <h3 class="fw-bold m-0" style="color: var(--navy);"><?= $t_user ?></h3>
            <small class="text-muted fw-bold">PENGGUNA AKTIF</small>
        </div>
    </div>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>