<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/helpers.php';

// Jika sudah login, langsung lempar ke dashboard
if (user_aktif()) { 
    header("Location: dashboard.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        flash("Selamat datang kembali!");
        header("Location: dashboard.php"); 
        exit;
    } else {
        flash("Email atau password salah.", "error");
    }
}

$judul_halaman = "Masuk";
require __DIR__ . '/templates/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        <div class="card p-4 border shadow-sm">
            <h4 class="text-center fw-bold mb-4" style="color: var(--navy);">Masuk</h4>
            
            <form method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email Kampus</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@mail.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="******" required>
                </div>
                <button type="submit" class="btn btn-amber w-100 fw-bold py-2">Masuk Sekarang</button>
            </form>

            <div class="text-center mt-3">
                <p class="small text-muted">Belum punya akun? <a href="register.php" class="text-decoration-none fw-bold" style="color: var(--navy);">Daftar</a></p>
            </div>

            <div class="mt-4 p-2 bg-light border rounded small text-center">
                <strong class="text-muted">Akun Percobaan:</strong><br>
                fayza@student.ipb.ac.id / password123
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>