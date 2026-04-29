<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/helpers.php';

// Menangkap input pencarian dan filter
$jenis = $_GET['jenis'] ?? 'semua';
$cari  = trim($_GET['q'] ?? '');

// Query dasar (tanpa WhatsApp, hanya data inti)
$sql = "SELECT l.*, b.nama AS kategori
        FROM laporan l
        LEFT JOIN barang b ON b.id = l.barang_id
        WHERE l.status='aktif'";
$param = [];

// Tambahan filter jika jenis dipilih
if (in_array($jenis, ['hilang','temuan'])) {
    $sql .= " AND l.jenis = ?"; 
    $param[] = $jenis;
}

// Tambahan filter jika kolom cari diisi
if ($cari !== '') {
    $sql .= " AND (l.judul ILIKE ? OR l.deskripsi ILIKE ? OR l.lokasi ILIKE ?)";
    array_push($param, "%$cari%", "%$cari%", "%$cari%");
}

$sql .= " ORDER BY l.dibuat_pada DESC";

$stmt = $pdo->prepare($sql); 
$stmt->execute($param);
$data = $stmt->fetchAll();

$judul_halaman = "Daftar Laporan";
require __DIR__ . '/templates/header.php';
?>

<div class="mb-4">
    <h4 class="fw-bold" style="color: var(--navy);">Daftar Laporan Kampus</h4>
    <p class="text-muted small">Cari barang yang hilang atau ditemukan di area Kampus.</p>
</div>

<div class="card p-3 border shadow-sm mb-4">
    <form class="row g-2" method="get">
        <div class="col-md-6">
            <input type="text" name="q" class="form-control" placeholder="Cari barang atau lokasi..." value="<?= htmlspecialchars($cari) ?>">
        </div>
        <div class="col-md-3">
            <select name="jenis" class="form-select">
                <option value="semua"  <?= $jenis==='semua' ? 'selected':'' ?>>Semua Jenis</option>
                <option value="hilang" <?= $jenis==='hilang' ? 'selected':'' ?>>Barang Hilang</option>
                <option value="temuan" <?= $jenis==='temuan' ? 'selected':'' ?>>Barang Temuan</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Cari</button>
        </div>
    </form>
</div>

<div class="row g-3">
    <?php if (!$data): ?>
        <div class="col-12">
            <div class="alert alert-light border text-center py-4 text-muted">
                Tidak ada laporan yang ditemukan.
            </div>
        </div>
    <?php endif; ?>

    <?php foreach ($data as $l): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border shadow-sm">
                <?php if ($l['foto']): ?>
                    <img src="uploads/<?= htmlspecialchars($l['foto']) ?>" class="card-img-top" style="height:160px; object-fit:cover;">
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center border-bottom" style="height:160px">
                        <i class="bi bi-image text-muted opacity-50" style="font-size:2rem"></i>
                    </div>
                <?php endif; ?>

                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge <?= $l['jenis']==='hilang' ? 'bg-danger' : 'bg-success' ?>" style="font-size: 0.7rem;">
                            <?= strtoupper($l['jenis']) ?>
                        </span>
                    </div>

                    <h6 class="fw-bold mb-2"><?= htmlspecialchars($l['judul']) ?></h6>
                    
                    <div class="small text-muted mb-1">
                        <i class="bi bi-geo-alt"></i> Tempat: <?= htmlspecialchars($l['lokasi'] ?: '-') ?>
                    </div>
                    
                    <div class="small text-muted mb-3">
                        <i class="bi bi-calendar"></i> Tanggal: <?= date('d M Y', strtotime($l['tanggal'])) ?>
                    </div>

                    <a href="detail_barang.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-outline-secondary w-100">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>