<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/helpers.php';
harus_login();

// Ambil daftar kategori barang untuk pilihan dropdown
$stmt_kat = $pdo->query("SELECT * FROM barang ORDER BY nama");
$daftar_barang = $stmt_kat->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis     = $_POST['jenis'] ?? 'hilang';
    $judul     = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $lokasi    = trim($_POST['lokasi'] ?? '');
    $tanggal   = $_POST['tanggal'] ?? date('Y-m-d');
    $barang_id = !empty($_POST['barang_id']) ? (int)$_POST['barang_id'] : null;
    $foto_db   = null;

    // Logika sederhana unggah foto
    if (!empty($_FILES['foto']['name'])) {
        $folder = __DIR__ . '/uploads';
        if (!is_dir($folder)) mkdir($folder, 0777, true);
        
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $boleh = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($ext, $boleh)) {
            $nama_file = uniqid('img_') . '.' . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], "$folder/$nama_file")) {
                $foto_db = $nama_file;
            }
        } else {
            flash("Format foto tidak didukung (Gunakan JPG/PNG).", "error");
        }
    }

    if ($judul && $deskripsi) {
        $stmt = $pdo->prepare("
            INSERT INTO laporan (user_id, barang_id, jenis, judul, deskripsi, lokasi, tanggal, foto)
            VALUES (?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([user_aktif(), $barang_id, $jenis, $judul, $deskripsi, $lokasi, $tanggal, $foto_db]);
        
        flash("Laporan berhasil dikirim!");
        header("Location: list_barang.php"); 
        exit;
    } else {
        flash("Judul dan deskripsi wajib diisi.", "error");
    }
}

$judul_halaman = "Buat Laporan";
require __DIR__ . '/templates/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        
        <div class="mb-4">
            <h4 class="fw-bold" style="color: var(--navy);">Buat Laporan Baru</h4>
            <p class="text-muted small">Silakan lengkapi formulir di bawah ini untuk melaporkan barang.</p>
        </div>

        <div class="card p-4 border shadow-sm">
            <form method="post" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label class="form-label small fw-bold">Jenis Kejadian:</label>
                    <div class="d-flex gap-4 mt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="j1" value="hilang" checked>
                            <label class="form-check-label small" for="j1">Kehilangan Barang</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="j2" value="temuan">
                            <label class="form-check-label small" for="j2">Penemuan Barang</label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama / Judul Barang</label>
                    <input type="text" name="judul" class="form-control form-control-sm" required placeholder="Contoh: Dompet Cokelat">
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="barang_id" class="form-select form-select-sm">
                            <option value="">-- Pilih --</option>
                            <?php foreach ($daftar_barang as $b): ?>
                                <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Lokasi di Kampus</label>
                    <input type="text" name="lokasi" class="form-control form-control-sm" placeholder="Contoh: Gedung Kuliah A" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Keterangan Detail</label>
                    <textarea name="deskripsi" class="form-control form-control-sm" rows="3" required placeholder="Ciri-ciri barang..."></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Unggah Foto</label>
                    <input type="file" name="foto" class="form-control form-control-sm" accept="image/*">
                    <div class="form-text" style="font-size: 0.7rem;">Hanya file gambar (JPG/PNG).</div>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Kirim Laporan</button>
                <a href="dashboard.php" class="btn btn-link w-100 text-decoration-none text-muted small mt-2">Batal</a>
                
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>