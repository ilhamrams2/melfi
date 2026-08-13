<?php
session_start();
include 'lib/koneksi.php';

$message = '';
$status_type = '';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $message = "Semua kolom pendaftaran wajib diisi!";
        $status_type = "danger";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Format email tidak valid! Harus mengandung karakter '@' dan domain benar.";
        $status_type = "danger";
    } else {
        $username = mysqli_real_escape_string($koneksi, $username);
        $email = mysqli_real_escape_string($koneksi, $email);
        $password = mysqli_real_escape_string($koneksi, $password);

        $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek_user) > 0) {
            $message = "Username sudah digunakan, silakan pilih nama lain.";
            $status_type = "danger";
        } else {
            // Level otomatis diset sebagai 'user'
            $query = "INSERT INTO users (username, password, level) VALUES ('$username', '$password', 'user')";
            if (mysqli_query($koneksi, $query)) {
                $_SESSION['pop_success'] = "Pendaftaran sukses! Silakan login.";
                header("Location: login.php");
                exit;
            } else {
                $message = "Gagal mendaftar: " . mysqli_error($koneksi);
                $status_type = "danger";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - kataKita.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?= $status_type; ?> alert-dismissible fade show" role="alert">
                    <?= $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-lg p-4 rounded-4">
                <div class="card-body">
                    <h3 class="fw-bold text-center mb-2">Daftar Akun</h3>
                    <p class="text-muted text-center small mb-4">Bergabung bersama kata<span class="text-danger">Kita</span>.id</p>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Buat nama pengguna" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat Email</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Buat kata sandi baru" required>
                        </div>
                        
                        <button type="submit" name="register" class="btn btn-danger w-100 fw-bold py-2 rounded-pill">Daftar Sekarang</button>
                        
                        <div class="text-center mt-3">
                            <span class="small text-muted">Sudah punya akun? </span>
                            <a href="login.php" class="text-decoration-none text-danger small fw-bold">Masuk di sini</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>