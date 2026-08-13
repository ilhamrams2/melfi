<?php
session_start();
include 'lib/koneksi.php';

if (!isset($_SESSION['user_level']) || $_SESSION['user_level'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = '';
$status_type = '';

if (isset($_POST['submit_berita'])) {
    $kategori = trim($_POST['kategori']);
    $judul    = trim($_POST['judul']);
    $konten   = trim($_POST['konten']);
    $tanggal  = trim($_POST['tanggal']);
    $gambar   = trim($_POST['gambar']);

    if (empty($kategori) || empty($judul) || empty($konten) || empty($tanggal) || empty($gambar)) {
        $message = "Gagal menerbitkan! Semua kolom data berita wajib diisi.";
        $status_type = "danger";
    } else {
        $query = "INSERT INTO berita (kategori, judul, konten, tanggal, gambar) VALUES (?, ?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($koneksi, $query)) {
            // Bind parameter dengan tipe string (sssss)
            mysqli_stmt_bind_param($stmt, "sssss", $kategori, $judul, $konten, $tanggal, $gambar);
            
            if (mysqli_stmt_execute($stmt)) {
                $message = "Berita baru berhasil ditambahkan dan diterbitkan ke web!";
                $status_type = "success";
            } else {
                $message = "Gagal menyimpan ke database: " . mysqli_stmt_error($stmt);
                $status_type = "danger";
            }
            mysqli_stmt_close($stmt);
        } else {
            $message = "Gagal menyiapkan database: " . mysqli_error($koneksi);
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
    <title>Dashboard Admin - kataKita.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Panel Admin</a>
            <div class="d-flex align-items-center">
                <a href="home.php" class="btn btn-outline-light btn-sm me-2">Lihat Website</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        
        <?php 
        if (isset($_SESSION['pop_success'])) {
            echo '<div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert"><strong>Sukses!</strong> '.$_SESSION['pop_success'].'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            unset($_SESSION['pop_success']);
        }
        if ($message): 
        ?>
            <div class="alert alert-<?= $status_type; ?> alert-dismissible fade show shadow-sm" role="alert">
                <strong>Informasi:</strong> <?= $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-3 rounded-3">
                    <h5 class="fw-bold mb-3">Tulis Berita Baru</h5>
                    <form action="" method="POST">
                        <div class="mb-2">
                            <label class="small fw-semibold">Kategori</label>
                            <input type="text" name="kategori" class="form-control form-control-sm" placeholder="Otomotif / Politik">
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Judul</label>
                            <input type="text" name="judul" class="form-control form-control-sm" placeholder="Judul Berita">
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Isi Konten Berita</label>
                            <textarea name="konten" class="form-control form-control-sm" rows="4" placeholder="Tulis isi berita..."></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control form-control-sm">
                        </div>
                        <div class="mb-3">
                            <label class="small fw-semibold">URL Link Gambar</label>
                            <input type="text" name="gambar" class="form-control form-control-sm" placeholder="https://domain.com/gambar.jpg">
                        </div>
                        <button type="submit" name="submit_berita" class="btn btn-success btn-sm w-100 fw-bold py-2">Terbitkan Berita</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-3 rounded-3">
                    <h5 class="fw-bold mb-3">Daftar Semua Berita</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small">
                            <thead class="table-secondary">
                                <tr>
                                    <th>No</th>
                                    <th>Kategori</th>
                                    <th>Judul</th>
                                    <th>Tanggal</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $result = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id_berita DESC");
                                while ($berita = mysqli_fetch_assoc($result)) {
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($berita['kategori']); ?></span></td>
                                    <td class="fw-bold"><?= htmlspecialchars($berita['judul']); ?></td>
                                    <td><?= $berita['tanggal']; ?></td>
                                    <td>
                                        <a href="pages/berita/update-berita.php?id=<?= $berita['id_berita']; ?>" class="btn btn-primary btn-sm px-2 py-0">Edit</a>
                                        <a href="pages/berita/delete-berita.php?id=<?= $berita['id_berita']; ?>" onclick="return confirm('Hapus berita ini dari database secara permanen?')" class="btn btn-danger btn-sm px-2 py-0">Hapus</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>