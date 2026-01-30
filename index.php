<?php session_start(); include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SweetCake Bakery - Home</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>🍰 SweetCake Bakery 🍰</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="menu.php">MenuKue</a>
        <a href="keranjang.php">Keranjang</a>
        <a href="login_admin.php" class="btn-admin">Login Penjual</a>
    </nav>
</header>

<section class="container">

    <div class="box kiri">
        <h2>Promo Hari Ini</h2>
        <ul>
            <li>Diskon 10% Brownies</li>
            <li>Gratis ongkir radius 2 km</li>
        </ul>
    </div>

    <div class="box tengah">
        <img src="foto1.jpg" class="gambar-tengah">
    </div>

    <div class="box kanan">
        <h2>Daftar Kue Terlaris</h2>
        <ul class="kue-list">
            <li>🍫 Brownies Lumer — Rp 25.000</li>
            <li>🍩 Donat Mini — Rp 18.000</li>
            <li>🍪 Choco Cookies — Rp 20.000</li>
        </ul>
        <a href="menu.php" class="btn-tambah">Lihat Semua Menu</a>
    </div>

</section>

<footer>
    <p>© 2025 SweetCake Bakery — Fresh & Homemade</p>
</footer>

</body>
</html>
