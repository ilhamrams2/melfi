<?php
if (isset($_GET['keyword'])) {
    include 'lib/koneksi.php';

    $keyword = trim($_GET['keyword']);
    if (!empty($keyword)) {
        $keyword = mysqli_real_escape_string($koneksi, $keyword);
        
        $query = mysqli_query($koneksi, "SELECT id_berita, judul, kategori FROM berita WHERE judul LIKE '%$keyword%' OR konten LIKE '%$keyword%' ORDER BY id_berita DESC LIMIT 5");
        
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<div style='border-bottom: 1px solid #f1f1f1;'>";
                echo "<a href='detail.php?id=" . $row['id_berita'] . "' style='display:block; padding:12px 16px; text-decoration:none; transition: background 0.2s;'>";
                echo "<span style='display:block; color:#dc3545; font-size:11px; font-weight:700; text-transform:uppercase; margin-bottom:2px;'>" . htmlspecialchars($row['kategori']) . "</span>";
                echo "<span style='color:#212529; font-size:14px; font-weight:500; display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>" . htmlspecialchars($row['judul']) . "</span>";
                echo "</a>";
                echo "</div>";
            }
        } else {
            echo "<div style='padding:15px; color:#8c98a4; font-size:13px; text-align:center;'>Berita tidak ditemukan...</div>";
        }
    }
    exit; // Menghentikan proses agar sisa kode HTML di bawah tidak ikut terkirim ke Ajax
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Search Berita</title>
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; padding: 50px;">

    <div style="position: relative; width: 100%; max-width: 500px; margin: 0 auto;">
        
        <input type="text" id="cari-berita" placeholder="Ketik kata kunci berita di sini..." autocomplete="off" 
               style="width: 100%; padding: 14px 20px; font-size: 15px; border: 1px solid #ced4da; border-radius: 30px; outline: none; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: border-color 0.2s;">
        
        <div id="hasil-pencarian" 
             style="position: absolute; top: 105%; left: 0; right: 0; background: #fff; border: 1px solid #e9ecef; border-radius: 12px; display: none; z-index: 999; box-shadow: 0 10px 25px rgba(0,0,0,0.1); overflow: hidden;">
        </div>

    </div>

    <script>
    const inputCari = document.getElementById('cari-berita');
    const hasilPencarian = document.getElementById('hasil-pencarian');

    let delayTimer;

    inputCari.addEventListener('input', function() {
        let keyword = this.value.trim();

        clearTimeout(delayTimer);

        if (keyword.length === 0) {
            hasilPencarian.innerHTML = '';
            hasilPencarian.style.display = 'none';
            return;
        }

        delayTimer = setTimeout(function() {
            fetch('?keyword=' + encodeURIComponent(keyword))
                .then(response => response.text())
                .then(data => {
                    if (data.trim() !== '') {
                        hasilPencarian.innerHTML = data;
                        hasilPencarian.style.display = 'block'; 
                    } else {
                        hasilPencarian.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error:', error));
        }, 300); 
    });

    document.addEventListener('click', function(e) {
        if (!inputCari.contains(e.target) && !hasilPencarian.contains(e.target)) {
            hasilPencarian.style.display = 'none';
        }
    });

    inputCari.addEventListener('focus', function() {
        if (this.value.trim().length > 0 && hasilPencarian.innerHTML !== '') {
            hasilPencarian.style.display = 'block';
        }
    });
    </script>

</body>
</html>