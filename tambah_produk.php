<?php
session_start();
include 'koneksi.php';

// Cek apakah sudah login sebagai penjual
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

// Proses Simpan Data ke Database
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Upload gambar
    $namaFile = $_FILES['gambar']['name'];
    $tmpFile = $_FILES['gambar']['tmp_name'];
    $folder = "images/";

    move_uploaded_file($tmpFile, $folder.$namaFile);

    $query = "INSERT INTO produk (nama_produk, harga, stok, gambar) 
              VALUES ('$nama', '$harga', '$stok', '$namaFile')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Produk Berhasil Ditambahkan!'); location='menu.php';</script>";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk - Penjual</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Kelola Data Produk</h1>
        <nav>
            <a href="menu.php">Lihat Hasil Update</a>
            <a href="index.php">Kembali ke Toko</a>
            <a href="laporan_penjualan.php">Laporan</a>
        </nav>
    </header>
    <section class="container">
        <div class="box">
            <h2>Tambah Kue Baru</h2>
            <form action="" method="POST">
                <label>Nama Kue:</label>
                <input type="text" name="nama" placeholder="Contoh: Roti Coklat" required>
                
                <label>Harga (Rp):</label>
                <input type="number" name="harga" placeholder="8000" required>
                
                <label>Stok Awal:</label>
                <input type="number" name="stok" placeholder="50" required>

                <label>Gambar Produk:</label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png" require>
                
                <button type="submit" name="simpan" class="btn-tambah" style="margin-top:20px;">
                    Simpan & Update Database
                </button>
            </form>
        </div>
    </section>
</body>
</html>