<?php
session_start();
include 'lib/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit;
}

$id_berita = intval($_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM berita WHERE id_berita = $id_berita");
$berita = mysqli_fetch_assoc($query);

if (!$berita) {
    echo "<script>alert('Berita tidak ditemukan!'); window.location.href='home.php';</script>";
    exit;
}

$is_logged_in = isset($_SESSION['username']) ? 'true' : 'false';

if (isset($_POST['kirim_komentar'])) {
    if (!isset($_SESSION['username'])) {
        echo "<script>alert('Anda harus masuk terlebih dahulu!'); window.location.href='login.php';</script>";
        exit;
    }
    
    $username_komentator = $_SESSION['username'];
    $isi_komentar = mysqli_real_escape_string($koneksi, trim($_POST['isi_komentar']));
    
    if (!empty($isi_komentar)) {
        $insert_komentar = mysqli_query($koneksi, "INSERT INTO komentar (id_berita, username, isi_komentar, tanggal_komentar) VALUES ($id_berita, '$username_komentator', '$isi_komentar', NOW())");
        if ($insert_komentar) {
            header("Location: detail.php?id=" . $id_berita . "#seksi-komentar");
            exit;
        }
    }
}

$ambilKomentar = mysqli_query($koneksi, "SELECT * FROM komentar WHERE id_berita = $id_berita ORDER BY id_komentar DESC");
$total_komentar = mysqli_num_rows($ambilKomentar);

$queryPopuler = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY RAND() LIMIT 5");

$url_artikel = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($berita['judul']); ?> - kataKita.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .konten-berita-lengkap p {
            margin-top: 0;
            margin-bottom: 14px;
            line-height: 1.65;
            font-size: 16px;
            color: #212529;
        }

        .theme-switch-container {
            display: inline-flex; align-items: center; background: #e9ecef; border-radius: 30px;
            padding: 4px; width: 64px; height: 32px; cursor: pointer; position: relative; transition: background 0.3s ease;
        }
        .theme-switch-handle {
            width: 24px; height: 24px; background: #fff; border-radius: 50%; display: flex;
            align-items: center; justify-content: center; position: absolute; left: 4px;
            transition: left 0.3s ease, background 0.3s ease; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            font-size: 14px; color: #ffc107;
        }

        .overlay-komentar-kunci {
            background-color: #f8f9fa;
            border: 1px dashed #ced4da;
            border-radius: 8px;
            padding: 30px 20px;
            text-align: center;
        }

        body.dark-mode { background-color: #121212 !important; color: #e0e0e0 !important; }
        body.dark-mode .card, body.dark-mode header, body.dark-mode footer, body.dark-mode .bg-white, body.dark-mode .modal-content {
            background-color: #1e1e1e !important; color: #e0e0e0 !important; border-color: #2d2d2d !important;
        }
        body.dark-mode a, body.dark-mode .text-dark, body.dark-mode h1, body.dark-mode h4, body.dark-mode h5, body.dark-mode h6 { color: #ffffff !important; }
        body.dark-mode .konten-berita-lengkap p { color: #d1d5db !important; }
        body.dark-mode .text-muted, body.dark-mode .text-white-50 { color: #a0a0a0 !important; }
        body.dark-mode .theme-switch-container { background: #343a40; }
        body.dark-mode .theme-switch-handle { left: 36px; color: #f8f9fa; background: #212529; }
        body.dark-mode .border-light, body.dark-mode .border-bottom { border-color: #2d2d2d !important; }
        body.dark-mode .overlay-komentar-kunci { background-color: #252525; border-color: #444; }
        body.dark-mode .bg-light { background-color: #2d2d2d !important; color: #ffffff !important; }
        
        .share-btn-item {
            text-decoration: none;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease;
        }
        .share-btn-item:hover {
            transform: scale(1.08);
        }
        .share-icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 4px;
        }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom sticky-top">
        <div class="container py-3">
            <div class="row align-items-center g-3">
                <div class="col-md-3 col-6">
                    <h3 class="fw-bold m-0 tracking-tight"><a href="home.php" class="text-dark text-decoration-none">kata<span class="text-danger">Kita</span>.id</a></h3>
                </div>
                
                <div class="col-md-5 col-12 order-3 order-md-2">
                    <a href="home.php" class="btn btn-outline-danger btn-sm rounded-pill px-3"><i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda</a>
                </div>

                <div class="col-md-4 col-6 order-2 order-md-3 text-end d-flex align-items-center justify-content-end gap-3">
                    <div class="theme-switch-container" onclick="ubahGayaTema()">
                        <div class="theme-switch-handle" id="themeHandle"><i class="bi bi-sun-fill"></i></div>
                    </div>

                    <?php if (isset($_SESSION['username'])): ?>
                        <span class="badge bg-danger p-2 rounded-pill small">Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="logout.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Keluar</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold">Masuk</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <div class="row g-4">
            
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 p-md-5 rounded bg-white">
                    <span class="text-danger fw-bold text-uppercase small d-block mb-2"><?= htmlspecialchars($berita['kategori']); ?></span>
                    <h1 class="fw-bold text-dark mb-3" style="font-size: 32px; line-height: 1.3;"><?= htmlspecialchars($berita['judul']); ?></h1>
                    
                    <div class="d-flex align-items-center gap-3 text-muted small mb-4 pb-3 border-bottom">
                        <span><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($berita['tanggal'])); ?></span>
                        <span><i class="bi bi-person-fill me-1"></i> Redaksi</span>
                    </div>

                    <div class="mb-4">
                        <img src="<?= htmlspecialchars($berita['gambar']); ?>" class="img-fluid rounded w-100" style="max-height: 450px; object-fit: cover;">
                    </div>

                    <div class="konten-berita-lengkap mt-4">
                        <?php 
                        $paragraf = explode("\n", $berita['konten']);
                        foreach ($paragraf as $p) {
                            if (trim($p) !== "") {
                                echo "<p>" . htmlspecialchars(trim($p)) . "</p>";
                            }
                        }
                        ?>
                    </div>

                    <div class="d-flex gap-4 border-top pt-4 mt-5">
                        <button onclick="kelolaAksiLike(this)" class="btn border-0 p-0 text-secondary fw-semibold small">
                            <i class="bi bi-heart fs-6"></i> <span>Like</span>
                        </button>
                        <a href="#seksi-komentar" class="btn border-0 p-0 text-secondary fw-semibold small">
                            <i class="bi bi-chat-left-text fs-6"></i> <span>Komentar (<?= $total_komentar; ?>)</span>
                        </a>
                        <button class="btn border-0 p-0 text-secondary fw-semibold small" data-bs-toggle="modal" data-bs-target="#shareModal">
                            <i class="bi bi-reply fs-5" style="transform: scaleX(-1);"></i> <span>Share</span>
                        </button>
                    </div>

                    <div id="seksi-komentar" class="mt-5 pt-4 border-top">
                        <h4 class="fw-bold mb-4">Kolom Komentar</h4>

                        <?php if (isset($_SESSION['username'])): ?>
                            <form action="" method="POST" class="mb-4">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Tulis Komentar sebagai: <span class="text-danger"><?= $_SESSION['username']; ?></span></label>
                                    <textarea name="isi_komentar" rows="3" class="form-control" placeholder="Tulis opini publik Anda mengenai berita ini secara bijak..." required></textarea>
                                </div>
                                <button type="submit" name="kirim_komentar" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold">Kirim Komentar</button>
                            </form>
                        <?php else: ?>
                            <div class="overlay-komentar-kunci mb-4" onclick="bukaModalProteksi()">
                                <i class="bi bi-lock-fill fs-3 text-secondary mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1">Ingin ikut berdiskusi?</h6>
                                <p class="text-muted small mb-3">Kolom komentar dikunci. Silakan masuk akun atau daftar terlebih dahulu.</p>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="login.php" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold">Masuk Akun</a>
                                    <a href="register.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold">Daftar Baru</a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="komentar-list d-flex flex-column gap-3">
                            <?php if ($total_komentar > 0): ?>
                                <?php while($kom = mysqli_fetch_assoc($ambilKomentar)): ?>
                                    <div class="p-3 bg-light rounded-3 border border-light <?php echo (isset($_SESSION['username']) && $_SESSION['username'] === $kom['username']) ? 'border-danger' : ''; ?>" style="background-color: rgba(0,0,0,0.02) !important;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold text-dark small"><i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($kom['username']); ?></span>
                                            <span class="text-muted" style="font-size: 11px;"><?= date('d/m/Y H:i', strtotime($kom['tanggal_komentar'])); ?></span>
                                        </div>
                                        <p class="m-0 small text-secondary" style="line-height: 1.5;"><?= nl2br(htmlspecialchars($kom['isi_komentar'])); ?></p>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="text-muted small text-center py-3">Belum ada tanggapan komentar. Jadilah yang pertama memberikan respon!</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 rounded bg-white">
                    <h5 class="fw-bold mb-4 text-dark text-uppercase pb-1 border-bottom border-2 border-dark" style="font-size: 16px;">Terpopuler Mingguan</h5>
                    <div class="d-flex flex-column gap-3">
                        <?php $rank = 1; while($pop = mysqli_fetch_assoc($queryPopuler)): ?>
                            <div class="d-flex gap-3 align-items-center pb-2 border-bottom border-light">
                                <div class="fw-bold text-muted fs-3">#<?= $rank++; ?></div>
                                <div>
                                    <span class="text-muted text-uppercase fw-semibold" style="font-size: 10px;"><?= htmlspecialchars($pop['kategori']); ?></span>
                                    <h6 class="fw-bold text-dark m-0 mt-1" style="font-size: 13px;"><a href="detail.php?id=<?= $pop['id_berita']; ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($pop['judul']); ?></a></h6>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold text-dark">Bagikan Berita</h6>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pt-3 pb-4">
                    <div class="d-flex justify-content-center gap-3 mb-4">
                        
                        <a href="https://api.whatsapp.com/send?text=Baca%20berita%20menarik%20ini:%20<?= urlencode($berita['judul'] . ' - ' . $url_artikel); ?>" target="_blank" class="share-btn-item text-success">
                            <div class="share-icon-circle bg-success bg-opacity-10">
                                <i class="bi bi-whatsapp fs-4"></i>
                            </div>
                            <span style="font-size: 10px;" class="fw-semibold">WhatsApp</span>
                        </a>

                        <a href="https://t.me/share/url?url=<?= urlencode($url_artikel); ?>&text=<?= urlencode($berita['judul']); ?>" target="_blank" class="share-btn-item text-info">
                            <div class="share-icon-circle bg-info bg-opacity-10">
                                <i class="bi bi-telegram fs-4"></i>
                            </div>
                            <span style="font-size: 10px;" class="fw-semibold">Telegram</span>
                        </a>

                        <a href="https://twitter.com/intent/tweet?url=<?= urlencode($url_artikel); ?>&text=<?= urlencode($berita['judul']); ?>" target="_blank" class="share-btn-item text-dark">
                            <div class="share-icon-circle bg-secondary bg-opacity-10">
                                <i class="bi bi-twitter-x fs-4"></i>
                            </div>
                            <span style="font-size: 10px;" class="fw-semibold">X (Twitter)</span>
                        </a>

                    </div>
                    
                    <div class="input-group p-1 bg-light rounded-pill border">
                        <input type="text" class="form-control form-control-sm bg-transparent border-0 ps-3 text-muted" 
                               id="linkBeritaUrl" 
                               value="<?= $url_artikel; ?>" 
                               readonly style="font-size: 11px;">
                        <button class="btn btn-danger btn-sm rounded-pill px-3 fw-bold" type="button" 
                                onclick="salinTautanBerita(document.getElementById('linkBeritaUrl').value)">
                            Salin
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="loginPromptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 p-3 text-center">
                <div class="modal-body">
                    <i class="bi bi-exclamation-circle-fill text-danger fs-1 mb-3 d-block"></i>
                    <h5 class="fw-bold mb-2">Akses Ditolak</h5>
                    <p class="text-muted small mb-4">Anda harus masuk menggunakan akun terdaftar atau membuat akun baru untuk bisa berpartisipasi memberikan komentar.</p>
                    <div class="d-grid gap-2">
                        <a href="login.php" class="btn btn-danger py-2 rounded-pill fw-bold">Masuk Akun</a>
                        <a href="register.php" class="btn btn-outline-secondary py-2 rounded-pill fw-bold">Belum punya akun? Daftar</a>
                        <button class="btn btn-link text-muted small border-0 text-decoration-none mt-2" data-bs-dismiss="modal">Nanti Saja</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white-50 py-5 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 katakita.id. Seluruh hak cipta dilindungi undang-undang.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var akunAktif = <?= $is_logged_in ?>;

        function bukaModalProteksi() {
            var modalProteksi = new bootstrap.Modal(document.getElementById('loginPromptModal'));
            modalProteksi.show();
        }

        function validasiAksiUser() {
            if (!akunAktif) {
                bukaModalProteksi();
                return false;
            }
            return true;
        }

        function kelolaAksiLike(elemen) {
            if (!validasiAksiUser()) return;
            var icon = elemen.querySelector('i');
            var spanText = elemen.querySelector('span');
            
            if (icon.classList.contains('bi-heart')) {
                icon.classList.remove('bi-heart');
                icon.classList.add('bi-heart-fill', 'text-danger');
                spanText.innerText = "Liked";
            } else {
                icon.classList.remove('bi-heart-fill', 'text-danger');
                icon.classList.add('bi-heart');
                spanText.innerText = "Like";
            }
        }

        function salinTautanBerita(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert("Tautan berita berhasil disalin ke clipboard!");
                var modalElement = document.getElementById('shareModal');
                var modalInstance = bootstrap.Modal.getInstance(modalElement);
                if (modalInstance) modalInstance.hide();
            }, function(err) {
                alert("Gagal menyalin tautan.");
            });
        }

        function ubahGayaTema() {
            document.body.classList.toggle('dark-mode');
            var handle = document.getElementById('themeHandle');
            
            if (document.body.classList.contains('dark-mode')) {
                handle.innerHTML = '<i class="bi bi-moon-stars-fill"></i>';
                localStorage.setItem('siteTheme', 'dark');
            } else {
                handle.innerHTML = '<i class="bi bi-sun-fill"></i>';
                localStorage.setItem('siteTheme', 'light');
            }
        }
        
        if (localStorage.getItem('siteTheme') === 'dark') {
            document.body.classList.add('dark-mode');
            document.getElementById('themeHandle').innerHTML = '<i class="bi bi-moon-stars-fill"></i>';
        }
    </script>
</body>
</html>