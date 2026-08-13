<?php
session_start();
include 'lib/koneksi.php';

$success_login = '';
if (isset($_SESSION['pop_success']) && isset($_SESSION['user_level']) && $_SESSION['user_level'] == 'user') {
    $success_login = $_SESSION['pop_success'];
    unset($_SESSION['pop_success']);
}

$is_logged_in = isset($_SESSION['username']) ? 'true' : 'false';

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : '';
$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, $_GET['kategori']) : '';

$whereClause = "WHERE 1=1";
if (!empty($keyword)) {
    $whereClause .= " AND (judul LIKE '%$keyword%' OR konten LIKE '%$keyword%')";
}
if (!empty($kategori_filter)) {
    $whereClause .= " AND kategori = '$kategori_filter'";
}

$is_filtering = (!empty($keyword) || !empty($kategori_filter));

if ($is_filtering) {
    $queryHasilFilter = mysqli_query($koneksi, "SELECT * FROM berita $whereClause ORDER BY id_berita DESC");
} else {
    $queryUtama = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id_berita DESC LIMIT 1");
    $beritaUtama = mysqli_fetch_assoc($queryUtama);

    $querySorotan = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id_berita DESC LIMIT 4 OFFSET 1");
    $queryTerbaru = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id_berita DESC LIMIT 6 OFFSET 5");
}

$queryPopuler = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY RAND() LIMIT 5");

$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . dirname($_SERVER['SCRIPT_NAME']);
$base_url = rtrim($base_url, '/\\') . '/';

$queryTicker = mysqli_query($koneksi, "SELECT id_berita, judul, kategori FROM berita ORDER BY id_berita DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kataKita.id - Portal Berita Terkini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .header-row-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .sorotan-premium-box {
            display: flex;
            align-items: stretch;
            gap: 24px;
        }
        .sorotan-premium-box .img-wrapper {
            flex: 1.2;
        }
        .sorotan-premium-box .img-wrapper img {
            width: 100%;
            height: 100%;
            min-height: 380px;
            object-fit: cover;
            border-radius: 8px;
        }
        .sorotan-premium-box .info-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .ringkasan-artikel p {
            margin-top: 0;
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .search-container-box { position: relative; }
        .live-search-dropdown {
            position: absolute; top: 100%; left: 0; width: 100%; 
            background: #ffffff; border: 1px solid #dee2e6; border-radius: 8px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1); z-index: 1080; display: none;
            max-height: 320px; overflow-y: auto; margin-top: 6px;
        }
        .live-search-dropdown a:hover {
            background-color: #f8f9fa !important;
        }

        .btn-action-trigger {
            background: none; border: none; padding: 0; color: #495057;
            font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;
        }

        .theme-switch-container {
            display: inline-flex;
            align-items: center;
            background: #e9ecef;
            border-radius: 30px;
            padding: 4px;
            width: 56px;
            height: 28px;
            cursor: pointer;
            position: relative;
            transition: background 0.3s ease;
            flex-shrink: 0; 
        }
        .theme-switch-handle {
            width: 20px;
            height: 20px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            left: 4px;
            transition: left 0.3s ease, background 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            font-size: 11px;
            color: #ffc107;
        }

        body.dark-mode { background-color: #121212 !important; color: #e0e0e0 !important; }
        body.dark-mode .card, body.dark-mode header, body.dark-mode footer, body.dark-mode .bg-white, body.dark-mode .modal-content {
            background-color: #1e1e1e !important; color: #e0e0e0 !important; border-color: #2d2d2d !important;
        }
        body.dark-mode a, body.dark-mode .text-dark, body.dark-mode h2, body.dark-mode h5, body.dark-mode h6, body.dark-mode .modal-title { color: #ffffff !important; }
        body.dark-mode .text-muted, body.dark-mode .text-white-50 { color: #a0a0a0 !important; }
        body.dark-mode .live-search-dropdown { background: #222; border-color: #333; }
        body.dark-mode .live-search-dropdown a { border-bottom-color: #2d2d2d !important; }
        body.dark-mode .live-search-dropdown a span { color: #ddd !important; }
        body.dark-mode .theme-switch-container { background: #343a40; }
        body.dark-mode .theme-switch-handle { left: 32px; color: #f8f9fa; background: #212529; }
        body.dark-mode .btn-close { filter: invert(1) grayscale(1) brightness(2); }
        body.dark-mode .bg-light, body.dark-mode .input-group-copy { background-color: #2d2d2d !important; border-color: #3d3d3d !important; }
        body.dark-mode .btn-action-trigger { color: #b0b0b0 !important; }
        body.dark-mode .share-text-label { color: #ffffff !important; }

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

        .tv-news-ticker-container {
            display: flex;
            align-items: stretch;
            background-color: #c8102e;
            color: #ffffff;
            height: 40px;
            overflow: hidden;
            font-family: sans-serif;
            border-bottom: 3px solid #ffcc00; 
        }
        .tv-news-ticker-label {
            background-color: #000000;
            color: #ffcc00;
            display: flex;
            align-items: center;
            font-weight: 800;
            font-size: 13px;
            padding: 0 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            z-index: 10;
            box-shadow: 4px 0 10px rgba(0,0,0,0.3);
            white-space: nowrap;
        }
        .tv-news-ticker-label i {
            margin-right: 6px;
            animation: kedip-merah 1s infinite alternate;
        }
        .tv-news-ticker-flow {
            flex-grow: 1;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
        }
        .tv-news-ticker-flow-inner {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%;
            animation: tv-marquee 30s linear infinite;
        }
        .tv-news-ticker-flow-inner:hover {
            animation-play-state: paused; 
        }
        .tv-news-item {
            display: inline-flex;
            align-items: center;
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .tv-news-item:hover {
            color: #ffcc00;
        }
        .tv-news-category {
            background-color: #ffffff;
            color: #c8102e;
            font-weight: 800;
            font-size: 10px;
            padding: 1px 6px;
            border-radius: 3px;
            margin-right: 8px;
            text-transform: uppercase;
        }
        .tv-news-separator {
            color: #ffcc00;
            margin: 0 24px;
            font-weight: bold;
        }

        @keyframes tv-marquee {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-100%, 0, 0); }
        }
        @keyframes kedip-merah {
            0% { opacity: 0.2; }
            100% { opacity: 1; }
        }

        body.dark-mode .tv-news-ticker-container {
            background-color: #1a0205; 
            border-bottom-color: #d4a017;
        }
        body.dark-mode .tv-news-ticker-label {
            background-color: #111111;
            color: #d4a017;
        }
        body.dark-mode .tv-news-category {
            background-color: #d4a017;
            color: #1a0205;
        }
        body.dark-mode .tv-news-separator {
            color: #d4a017;
        }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom sticky-top">
        <div class="container py-3">
            <div class="row align-items-center header-row-container g-3">
                
                <div class="col-md-3 col-6">
                    <h3 class="fw-bold m-0 tracking-tight"><a href="home.php" class="text-dark text-decoration-none">kata<span class="text-danger">Kita</span>.id</a></h3>
                </div>
                
                <div class="col-md-4 col-12 order-3 order-md-2 search-container-box">
                    <form action="home.php" method="GET" class="d-flex" onsubmit="return true;">
                        <div class="input-group">
                            <input type="text" id="liveSearchInput" name="keyword" value="<?= htmlspecialchars($keyword); ?>" class="form-control rounded-pill-start border-end-0" placeholder="Cari berita..." autocomplete="off">
                            <button class="btn btn-danger rounded-pill-end px-3" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                    <div id="boxHasilSearch" class="live-search-dropdown"></div>
                </div>

                <div class="col-md-5 col-6 order-2 order-md-3 text-end d-flex align-items-center justify-content-end gap-2 gap-sm-3">
                    
                    <div class="theme-switch-container" onclick="ubahGayaTema()">
                        <div class="theme-switch-handle" id="themeHandle">
                            <i class="bi bi-sun-fill"></i>
                        </div>
                    </div>

                    <?php if (isset($_SESSION['username'])): ?>
                        <span class="badge bg-danger p-2 rounded-pill small text-truncate" style="max-width: 120px;">Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>
                        <?php if (isset($_SESSION['user_level']) && $_SESSION['user_level'] == 'admin'): ?>
                            <a href="index.php" class="btn btn-dark btn-sm rounded-pill px-3 fw-bold flex-shrink-0">Dashboard</a>
                        <?php endif; ?>
                        <a href="logout.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 flex-shrink-0">Keluar</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold flex-shrink-0">Masuk</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="bg-dark text-white py-2">
            <div class="container">
                <div class="d-flex gap-4 overflow-x-auto small text-nowrap py-1">
                    <a href="home.php" class="text-white-50 text-decoration-none">Beranda</a>
                    <a href="home.php?kategori=Nasional" class="text-white-50 text-decoration-none">Nasional</a>
                    <a href="home.php?kategori=Internasional" class="text-white-50 text-decoration-none">Internasional</a>
                    <a href="home.php?kategori=Teknologi" class="text-white-50 text-decoration-none">Teknologi</a>
                    <a href="home.php?kategori=Hiburan" class="text-white-50 text-decoration-none">Hiburan</a>
                    <a href="home.php?kategori=Olahraga" class="text-white-50 text-decoration-none">Olahraga</a>
                    <a href="home.php?kategori=Ekonomi" class="text-white-50 text-decoration-none">Ekonomi</a>
                    <a href="home.php?kategori=Pendidikan" class="text-white-50 text-decoration-none">Pendidikan</a>
                    <a href="home.php?kategori=Kesehatan" class="text-white-50 text-decoration-none">Kesehatan</a>
                    <a href="home.php?kategori=Sains" class="text-white-50 text-decoration-none">Sains</a>
                    <a href="home.php?kategori=Otomotif" class="text-white-50 text-decoration-none">Otomotif</a>
                    <a href="home.php?kategori=Gaya Hidup dan Travel" class="text-white-50 text-decoration-none">Gaya Hidup dan Travel</a>
                </div>
            </div>
        </div>
    </header>

    <div class="tv-news-ticker-container">
        <div class="tv-news-ticker-label">
            <i class="bi bi-broadcast text-danger"></i> Kilas Berita
        </div>
        <div class="tv-news-ticker-flow">
            <div class="tv-news-ticker-flow-inner">
                <?php 
                $first = true;
                if ($queryTicker && mysqli_num_rows($queryTicker) > 0) {
                    while ($ticker = mysqli_fetch_assoc($queryTicker)) {
                        if (!$first) {
                            echo '<span class="tv-news-separator">•</span>';
                        }
                        $first = false;
                        ?>
                        <a href="detail.php?id=<?= $ticker['id_berita']; ?>" class="tv-news-item">
                            <span class="tv-news-category"><?= htmlspecialchars($ticker['kategori']); ?></span>
                            <?= htmlspecialchars($ticker['judul']); ?>
                        </a>
                        <?php
                    }
                } else {
                    echo '<span class="tv-news-item">Belum ada berita terpopuler hari ini. Tetap pantau kataKita.id!</span>';
                }
                ?>
            </div>
        </div>
    </div>

    <main class="container my-5">
        <?php if ($is_filtering): ?>
            <h4 class="fw-bold mb-4">Hasil Pencarian Berita</h4>
            <div class="row g-4">
                <?php if (mysqli_num_rows($queryHasilFilter) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($queryHasilFilter)): ?>
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm rounded overflow-hidden bg-white">
                                <img src="<?= htmlspecialchars($row['gambar']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                                <div class="card-body p-4 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="text-danger fw-bold text-uppercase small d-block mb-2"><?= htmlspecialchars($row['kategori']); ?></span>
                                        <h5 class="fw-bold"><a href="detail.php?id=<?= $row['id_berita']; ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($row['judul']); ?></a></h5>
                                    </div>
                                    <div class="d-flex gap-4 border-top pt-3 mt-3">
                                        <button onclick="kelolaAksiLike(this)" class="btn-action-trigger text-secondary">
                                            <i class="bi bi-heart fs-6"></i> <span>Like</span>
                                        </button>
                                        <a href="detail.php?id=<?= $row['id_berita']; ?>#seksi-komentar" class="btn-action-trigger text-secondary text-decoration-none">
                                            <i class="bi bi-chat-left-text fs-6"></i> <span>Komentar</span>
                                        </a>
                                        <button type="button" class="btn-action-trigger text-secondary" onclick="bukaModalShare('<?= $row['id_berita']; ?>', '<?= bersihkanKutipJS($row['judul']); ?>')">
                                            <i class="bi bi-reply fs-5" style="transform: scaleX(-1);"></i> <span>Share</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted">Pencarian kata kunci tidak ditemukan.</p>
                <?php endif; ?>
            </div>

        <?php else: ?>

            <div class="row g-4">
                <div class="col-lg-8">
                    <?php if ($beritaUtama): ?>
                        <div class="card border-0 shadow-sm p-4 rounded mb-5 bg-white">
                            <div class="sorotan-premium-box">
                                <div class="img-wrapper">
                                    <img src="<?= htmlspecialchars($beritaUtama['gambar']); ?>">
                                </div>
                                <div class="info-wrapper">
                                    <div>
                                        <span class="text-danger fw-bold text-uppercase small d-block mb-2"><?= htmlspecialchars($beritaUtama['kategori']); ?></span>
                                        <h2 class="fw-bold text-dark mb-3" style="font-size: 26px; line-height: 1.3;"><a href="detail.php?id=<?= $beritaUtama['id_berita']; ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($beritaUtama['judul']); ?></a></h2>
                                        <div class="text-muted small ringkasan-artikel">
                                            <p><?= substr(htmlspecialchars($beritaUtama['konten']), 0, 180); ?>...</p>
                                        </div>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block mb-2"><i class="bi bi-calendar3 me-1"></i> <?= date('d-m-Y', strtotime($beritaUtama['tanggal'])); ?></small>
                                        <div class="d-flex gap-4 border-top pt-3">
                                            <button onclick="kelolaAksiLike(this)" class="btn-action-trigger text-secondary">
                                                <i class="bi bi-heart fs-6"></i> <span>Like</span>
                                            </button>
                                            <a href="detail.php?id=<?= $beritaUtama['id_berita']; ?>#seksi-komentar" class="btn-action-trigger text-secondary text-decoration-none">
                                                <i class="bi bi-chat-left-text fs-6"></i> <span>Komentar</span>
                                            </a>
                                            <button type="button" class="btn-action-trigger text-secondary" onclick="bukaModalShare('<?= $beritaUtama['id_berita']; ?>', '<?= bersihkanKutipJS($beritaUtama['judul']); ?>')">
                                                <i class="bi bi-reply fs-5" style="transform: scaleX(-1);"></i> <span>Share</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <h5 class="fw-bold mb-4 text-dark text-uppercase pb-1 border-bottom border-2 border-danger" style="font-size: 16px;">Berita Terbaru</h5>
                    <div class="row g-4">
                        <?php while ($row = mysqli_fetch_assoc($queryTerbaru)): ?>
                            <div class="col-md-6">
                                <div class="card h-100 border-0 shadow-sm rounded overflow-hidden bg-white">
                                    <img src="<?= htmlspecialchars($row['gambar']); ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                                        <div>
                                            <span class="text-danger fw-bold text-uppercase small d-block mb-2"><?= htmlspecialchars($row['kategori']); ?></span>
                                            <h6 class="fw-bold text-dark"><a href="detail.php?id=<?= $row['id_berita']; ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($row['judul']); ?></a></h6>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block mb-2"><i class="bi bi-calendar me-1"></i> <?= date('d-m-Y', strtotime($row['tanggal'])); ?></small>
                                            <div class="d-flex gap-4 border-top pt-3">
                                                <button onclick="kelolaAksiLike(this)" class="btn-action-trigger text-secondary">
                                                    <i class="bi bi-heart fs-6"></i> <span>Like</span>
                                                </button>
                                                <a href="detail.php?id=<?= $row['id_berita']; ?>#seksi-komentar" class="btn-action-trigger text-secondary text-decoration-none">
                                                    <i class="bi bi-chat-left-text fs-6"></i> <span>Komentar</span>
                                                </a>
                                                <button type="button" class="btn-action-trigger text-secondary" onclick="bukaModalShare('<?= $row['id_berita']; ?>', '<?= bersihkanKutipJS($row['judul']); ?>')">
                                                    <i class="bi bi-reply fs-5" style="transform: scaleX(-1);"></i> <span>Share</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4 rounded bg-white mb-4">
                        <h5 class="fw-bold mb-4 text-dark text-uppercase pb-1 border-bottom border-2 border-dark" style="font-size: 16px;">Sorotan Utama</h5>
                        <div class="d-flex flex-column gap-3">
                            <?php while ($row = mysqli_fetch_assoc($querySorotan)): ?>
                                <div class="d-flex gap-3 align-items-center pb-2 border-bottom border-light">
                                    <img src="<?= htmlspecialchars($row['gambar']); ?>" class="rounded" style="width: 80px; height: 60px; object-fit: cover;">
                                    <div>
                                        <span class="text-danger text-uppercase fw-semibold" style="font-size: 10px;"><?= htmlspecialchars($row['kategori']); ?></span>
                                        <h6 class="fw-bold text-dark m-0 mt-1" style="font-size: 13px;"><a href="detail.php?id=<?= $row['id_berita']; ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($row['judul']); ?></a></h6>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm p-4 rounded bg-white">
                        <h5 class="fw-bold mb-4 text-dark text-uppercase pb-1 border-bottom border-2 border-dark" style="font-size: 16px;">Terpopuler Mingguan</h5>
                        <div class="d-flex flex-column gap-3">
                            <?php $rank = 1; while ($pop = mysqli_fetch_assoc($queryPopuler)): ?>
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

        <?php endif; ?>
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
                        
                        <a href="#" id="shareWA" target="_blank" class="share-btn-item text-success">
                            <div class="share-icon-circle bg-success bg-opacity-10">
                                <i class="bi bi-whatsapp fs-4"></i>
                            </div>
                            <span style="font-size: 10px;" class="fw-semibold share-text-label text-secondary">WhatsApp</span>
                        </a>

                        <a href="#" id="shareTG" target="_blank" class="share-btn-item text-info">
                            <div class="share-icon-circle bg-info bg-opacity-10">
                                <i class="bi bi-telegram fs-4"></i>
                            </div>
                            <span style="font-size: 10px;" class="fw-semibold share-text-label text-secondary">Telegram</span>
                        </a>

                        <a href="#" id="shareX" target="_blank" class="share-btn-item text-dark">
                            <div class="share-icon-circle bg-secondary bg-opacity-10">
                                <i class="bi bi-twitter-x fs-4"></i>
                            </div>
                            <span style="font-size: 10px;" class="fw-semibold share-text-label text-secondary">X (Twitter)</span>
                        </a>

                    </div>
                    
                    <div class="input-group p-1 bg-light rounded-pill border input-group-copy">
                        <input type="text" class="form-control form-control-sm bg-transparent border-0 ps-3 text-muted" 
                               id="linkBeritaUrl" 
                               value="" 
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

    <div class="modal fade" id="loginAlertModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 400px;">
            <div class="modal-content border-0 shadow-lg rounded-4 text-white" style="background-color: #1e1e1e; padding: 24px;">
                <div class="modal-body text-center p-0">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger text-white rounded-circle mb-4" style="width: 56px; height: 56px;">
                        <i class="bi bi-exclamation-lg fs-2 fw-bold"></i>
                    </div>
                    
                    <h4 class="fw-bold mb-3 text-white">Akses Ditolak</h4>
                    <p class="small text-white-50 px-2 mb-4" style="line-height: 1.5; font-size: 14px;">
                        Anda harus masuk menggunakan akun terdaftar atau membuat akun baru untuk bisa berpartisipasi memberikan like.
                    </p>
                    
                    <div class="d-grid gap-2 mb-3">
                        <a href="login.php" class="btn btn-danger rounded-pill fw-bold py-2" style="font-size: 15px;">Masuk Akun</a>
                        <a href="login.php" class="btn btn-outline-secondary text-white rounded-pill fw-bold py-2 border-secondary" style="font-size: 15px; background-color: transparent;">Belum punya akun? Daftar</a>
                    </div>
                    
                    <button type="button" class="btn btn-link text-white-50 text-decoration-none small mt-2 p-0" data-bs-dismiss="modal" style="font-size: 13px;">Nanti Saja</button>
                </div>
            </div>
        </div>
    </div>

   <footer class="bg-dark text-white-50 py-5 mt-5 border-top border-secondary">
        <div class="container">
            <div class="row gy-4 mb-4">
                <div class="col-md-4">
                    <h4 class="fw-bold text-white mb-3">kata<span class="text-danger">Kita</span>.id</h4>
                    <p class="small" style="line-height: 1.6;">Portal berita terkini dan tepercaya, menyajikan informasi terhangat seputar nasional, internasional, teknologi, hiburan, dan olahraga secara akurat.</p>
                </div>
                
                <div class="col-md-4 px-md-5">
                    <h6 class="text-white fw-bold mb-3 text-uppercase" style="font-size: 14px; tracking-spacing: 1px;">Kategori Berita</h6>
                    <div class="row g-2">
                        <div class="col-6 d-flex flex-column gap-2 small">
                            <a href="home.php?kategori=Nasional" class="text-white-50 text-decoration-none hover-white">Nasional</a>
                            <a href="home.php?kategori=Internasional" class="text-white-50 text-decoration-none hover-white">Internasional</a>
                            <a href="home.php?kategori=Teknologi" class="text-white-50 text-decoration-none hover-white">Teknologi</a>
                        </div>
                        <div class="col-6 d-flex flex-column gap-2 small">
                            <a href="home.php?kategori=Hiburan" class="text-white-50 text-decoration-none hover-white">Hiburan</a>
                            <a href="home.php?kategori=Olahraga" class="text-white-50 text-decoration-none hover-white">Olahraga</a>
                            <a href="home.php?kategori=Ekonomi" class="text-white-50 text-decoration-none hover-white">Ekonomi</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <h6 class="text-white fw-bold mb-3 text-uppercase" style="font-size: 14px; tracking-spacing: 1px;">Hubungi Kami</h6>
                    <p class="small mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i> Jl. Pers Raya No. 10, Jakarta, Indonesia</p>
                    <p class="small mb-3"><i class="bi bi-envelope-fill text-danger me-2"></i> redaksi@kataKita.id</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-youtube"></i></a>
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
            </div>

            <div class="border-top border-secondary pt-4 mt-2 text-center">
                <p class="mb-0 small">&copy; 2026 katakita.id. Seluruh hak cipta dilindungi undang-undang.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var akunAktif = <?= $is_logged_in ?>;
        var siteBaseUrl = '<?= $base_url; ?>';

        function validasiAksiUser() {
            if (!akunAktif) {
                var modalPeringatan = new bootstrap.Modal(document.getElementById('loginAlertModal'));
                modalPeringatan.show();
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
                elemen.classList.remove('text-secondary');
                elemen.classList.add('text-danger');
                spanText.innerText = "Liked";
            } else {
                icon.classList.remove('bi-heart-fill', 'text-danger');
                icon.classList.add('bi-heart');
                elemen.classList.remove('text-danger');
                elemen.classList.add('text-secondary');
                spanText.innerText = "Like";
            }
        }

        function bukaModalShare(idBerita, judulBerita) {
            var fullUrl = siteBaseUrl + "detail.php?id=" + idBerita;
            
            document.getElementById('linkBeritaUrl').value = fullUrl;
            
            document.getElementById('shareWA').href = "https://api.whatsapp.com/send?text=" + encodeURIComponent("Baca berita menarik ini: " + judulBerita + " - " + fullUrl);
            document.getElementById('shareTG').href = "https://t.me/share/url?url=" + encodeURIComponent(fullUrl) + "&text=" + encodeURIComponent(judulBerita);
            document.getElementById('shareX').href = "https://twitter.com/intent/tweet?url=" + encodeURIComponent(fullUrl) + "&text=" + encodeURIComponent(judulBerita);
            
            var targetModal = new bootstrap.Modal(document.getElementById('shareModal'));
            targetModal.show();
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

        document.addEventListener("DOMContentLoaded", function() {
            var searchInput = document.getElementById('liveSearchInput');
            var targetBox = document.getElementById('boxHasilSearch');

            if(searchInput) {
                searchInput.addEventListener('input', function() {
                    var keywordVal = this.value;
                    
                    if (keywordVal.trim() === "") { 
                        targetBox.style.display = "none"; 
                        return; 
                    }
                    
                    var kirimData = new XMLHttpRequest();
                    kirimData.onreadystatechange = function() {
                        if (this.readyState === 4 && this.status === 200) {
                            targetBox.innerHTML = this.responseText;
                            targetBox.style.display = "block";
                        }
                    };
                    kirimData.open("GET", "search-ajax.php?keyword=" + encodeURIComponent(keywordVal), true);
                    kirimData.send();
                });
            }
        });

        document.addEventListener("click", function(event) {
            if (event.target.id !== "liveSearchInput") {
                var box = document.getElementById('boxHasilSearch');
                if(box) box.style.display = "none";
            }
        });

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
<?php
function bersihkanKutipJS($str) {
    return str_replace(["'", '"'], ["\\'", '\\"'], $str);
}
?>