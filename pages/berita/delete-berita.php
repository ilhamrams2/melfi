<?php
include __DIR__ . '/../../lib/koneksi.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $query = "DELETE FROM berita WHERE id_berita = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            // Set session sukses agar index.php bisa menampilkan alert Bootstrap yang cantik
            session_start();
            $_SESSION['pop_success'] = "Berita berhasil dihapus secara permanen!";
            header("Location: ../../index.php");
            exit();
        } else {
            $error = mysqli_stmt_error($stmt);
            echo "<script>alert('Gagal menghapus berita: " . addslashes($error) . "'); window.location.href='../../index.php';</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Gagal menyiapkan perintah hapus.'); window.location.href='../../index.php';</script>";
    }
} else {
    header("Location: ../../index.php");
    exit();
}
?>