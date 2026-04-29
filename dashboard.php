<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/helpers.php';
harus_login();

$uid = user_aktif();

// Ambil data profil user
$stmt_user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt_user->execute([$uid]);
$user = $stmt_user->fetch();

// Ambil daftar laporan milik user tersebut
$stmt_lap = $pdo->prepare("SELECT l.*, b.nama as kategori 
                           FROM laporan l 
                           LEFT JOIN barang b ON l.barang_id = b.id 
                           WHERE l.user_id = ? 
                           ORDER BY l.dibuat_pada DESC");
$stmt_lap->execute([$uid]);
$laporan_saya = $stmt_lap->fetchAll();

$judul_halaman = "Dashboard Saya";
require __DIR__ . '/templates/header.php';
?>

<div class="card p-4 mb-4 border shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h3 class="fw-bold mb-1" style="color: var(--navy);"><?= htmlspecialchars($user['nama']) ?></h3>
            <p class="text-muted mb-3"><?= htmlspecialchars($user['email']) ?></p>
            <div class="d-inline-block p-2 border rounded bg-light">
                <small class="fw-bold">Poin Kejujuran: <span style="color: var(--amber);">150</span></small>
            </div>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="lapor.php" class="btn btn-amber">+ Buat Laporan</a>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3">Riwayat Laporan Saya</h5>

<?php if (!$laporan_saya): ?>
    <div class="alert alert-light border text-center py-5">
        <p class="mb-0 text-muted">Anda belum pernah membuat laporan.</p>
        <a href="lapor.php" class="small text-decoration-none">Mulai lapor sekarang &rarr;</a>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($laporan_saya as $l): ?>
            <div class="col-md-6">
                <div class="card h-100 border shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge <?= $l['jenis'] === 'hilang' ? 'bg-danger' : 'bg-success' ?>">
                                <?= strtoupper($l['jenis']) ?>
                            </span>
                            <small class="text-muted"><?= date('d/m/Y', strtotime($l['tanggal'])) ?></small>
                        </div>

                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($l['judul']) ?></h6>
                        <p class="small text-muted mb-3">
                            <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($l['lokasi']) ?>
                        </p>

                        <p class="small text-muted mb-3">
                            <?= htmlspecialchars(substr($l['deskripsi'], 0, 80)) ?>...
                        </p>

                        <a href="detail_barang.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-outline-secondary w-100">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/templates/footer.php'; ?>