<?php
session_start();
include 'koneksi.php';

$menu = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Menu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>🍰 SweetCake Bakery</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="menu.php">Menu Kue</a>
        <a href="keranjang.php">Keranjang</a>
    </nav>
</header>

<section class="menu-section">
    <h2 class="menu-title">Daftar Menu Kue</h2>

    <div class="menu-grid">
        <?php while($m = mysqli_fetch_assoc($menu)): ?>
            <div class="menu-card">
                <img src="images/<?= $m['gambar'] ?>">
                <h3><?= $m['nama_produk'] ?></h3>
                <p class="harga">Rp <?= number_format($m['harga'], 0, ',', '.') ?></p>

                <a href="tambah.php?id=<?= $m['id_produk'] ?>" class="btn-tambah">
                   Tambah ke Keranjang
                </a>
            </div>
        <?php endwhile ?>
    </div>
</section>

</body>
</html>
