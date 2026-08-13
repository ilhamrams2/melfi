<?php
include '../../lib/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: ../../index.php");
    exit;
}

$id = intval($_GET['id']);

$result = mysqli_query($koneksi, "SELECT * FROM berita WHERE id_berita=$id");
$berita = mysqli_fetch_assoc($result);

if (!$berita) {
    echo "Berita tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Berita</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    
<form action="" method="POST">
    <h2>Edit Berita</h2>
    
    <label>Kategori</label>
    <input type="text" name="kategori" required value="<?= htmlspecialchars($berita['kategori']); ?>">
    
    <label>Judul</label>
    <input type="text" name="judul" required value="<?= htmlspecialchars($berita['judul']); ?>">
    
    <label>Konten</label>
    <textarea name="konten" required><?= htmlspecialchars($berita['konten']); ?></textarea>
    
    <label>Tanggal (Hari-Bulan-Tahun)</label>
    <input type="text" name="tanggal" placeholder="DD-MM-YYYY" required value="<?= date('d-m-Y', strtotime($berita['tanggal'])); ?>">
    
    <label>Gambar</label>
    <input type="text" name="gambar" required value="<?= htmlspecialchars($berita['gambar']); ?>">
    
    <button type="submit" name="submit">Update Berita</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $judul    = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $konten   = mysqli_real_escape_string($koneksi, $_POST['konten']);
    
    // Konversi format tanggal DD-MM-YYYY ke YYYY-MM-DD untuk MySQL
    $tanggal_input = $_POST['tanggal'];
    $date_tgl = DateTime::createFromFormat('d-m-Y', $tanggal_input);
    $tanggal = $date_tgl ? $date_tgl->format('Y-m-d') : date('Y-m-d');

    $gambar   = mysqli_real_escape_string($koneksi, $_POST['gambar']);
    
    $query = "UPDATE berita SET 
              kategori='$kategori', 
              judul='$judul', 
              konten='$konten', 
              tanggal='$tanggal', 
              gambar='$gambar' 
              WHERE id_berita=$id";
              
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Berita berhasil diperbarui!'); window.location.href='../../index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui berita: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
</body>
</html>