<?php
session_start();
include 'lib/koneksi.php';

$message = '';
$status_type = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $message = "Semua kolom login wajib diisi!";
        $status_type = "danger";
    } else {
        $username = mysqli_real_escape_string($koneksi, $username);
        $password = mysqli_real_escape_string($koneksi, $password);

        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
        
        if (mysqli_num_rows($query) > 0) {
            $user = mysqli_fetch_assoc($query);
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_level'] = $user['level'];

            $_SESSION['pop_success'] = "Login Berhasil! Selamat datang " . $user['username'];
            
            if ($user['level'] == 'admin') {
                header("Location: index.php");
            } else {
                header("Location: home.php");
            }
            exit;
        } else {
            $message = "Username atau Password salah!";
            $status_type = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - kataKita.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <?php 
            if (isset($_SESSION['pop_success'])) {
                echo '<div class="alert alert-success alert-dismissible fade show">'.$_SESSION['pop_success'].'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                unset($_SESSION['pop_success']);
            }
            if (!empty($message)): 
            ?>
                <div class="alert alert-<?= $status_type; ?> alert-dismissible fade show" role="alert">
                    <?= $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-lg p-4 rounded-4">
                <div class="card-body">
                    <h3 class="fw-bold text-center mb-4">kata<span class="text-danger">Kita</span>.id</h3>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-danger w-100 fw-bold py-2 rounded-pill">Masuk</button>
                        
                        <div class="text-center mt-3">
                            <span class="small text-muted">Belum memiliki akun? </span>
                            <a href="register.php" class="text-decoration-none text-danger small fw-bold">Daftar Akun Baru</a>
                        </div>
                        <div class="text-center mt-2">
                            <a href="home.php" class="text-decoration-none text-muted small">&larr; Kembali ke Beranda</a>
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