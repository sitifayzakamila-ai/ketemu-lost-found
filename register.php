<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/helpers.php';

if (user_aktif()) { 
    header("Location: dashboard.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($password) < 6) {
        flash("Password minimal 6 karakter.", "error");
    } else {
        // Cek apakah email sudah ada
        $cek = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $cek->execute([$email]);
        
        if ($cek->fetch()) {
            flash("Email sudah terdaftar.", "error");
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password) VALUES (?,?,?)");
            $stmt->execute([$nama, $email, $hash]);
            
            flash("Berhasil daftar! Silakan masuk.");
            header("Location: login.php"); 
            exit;
        }
    }
}

$judul_halaman = "Daftar";
require __DIR__ . '/templates/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        <div class="card p-4 border shadow-sm">
            <h4 class="text-center fw-bold mb-4" style="color: var(--navy);">Daftar Akun</h4>
            
            <form method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email Kampus</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@mail.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
                <button type="submit" class="btn btn-amber w-100 fw-bold py-2">Daftar Akun</button>
            </form>

            <div class="text-center mt-3">
                <p class="small text-muted">Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold" style="color: var(--navy);">Masuk</a></p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>