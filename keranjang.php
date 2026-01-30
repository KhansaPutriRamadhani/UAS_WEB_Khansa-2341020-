<?php
session_start();
include 'koneksi.php'; // Menghubungkan ke database

// 1. LOGIKA MENGHAPUS PRODUK
if(isset($_GET['hapus'])){
    $id_hapus = $_GET['hapus'];
    unset($_SESSION['keranjang'][$id_hapus]);
    echo "<script>alert('Produk telah dihapus dari keranjang'); location='keranjang.php';</script>";
}

// 2. LOGIKA UPDATE JUMLAH (QUANTITY)
if (isset($_POST['update_keranjang'])) {
    foreach ($_POST['jumlah'] as $id_produk => $jumlah_baru) {
        // Jika jumlah diubah ke 0 atau negatif, hapus dari keranjang
        if ($jumlah_baru <= 0) {
            unset($_SESSION['keranjang'][$id_produk]);
        } else {
            $_SESSION['keranjang'][$id_produk] = $jumlah_baru;
        }
    }
    echo "<script>alert('Keranjang telah diperbarui'); location='keranjang.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja - SweetCake Bakery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🍰 SweetCake Bakery</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="menu.php">Menu Kue</a>
        <a href="keranjang.php">Keranjang</a>
        <a href="index.php?role=admin" class="btn-admin">Login Penjual</a>
    </nav>
</header>

<section class="container">
    <div class="box">
        <h2>Isi Keranjang Belanja</h2>

        <?php if(empty($_SESSION['keranjang'])): ?>
            <p class="cart-empty">Keranjang masih kosong. Yuk, pilih kue lezat di <a href="menu.php">Menu Kue</a>!</p>
        <?php else: ?>
            
            <form method="post" action="">
                <table border="1" cellpadding="10" style="width:100%; border-collapse:collapse; background: rgba(255,255,255,0.5); border-radius: 8px;">
                    <thead>
                        <tr style="background: #6ec1b8; color: white;">
                            <th>No</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $nomor = 1;
                        $total_belanja = 0;
                        foreach($_SESSION['keranjang'] as $id_produk => $jumlah): 
                            $ambil = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id_produk'");
                            $pecah = mysqli_fetch_assoc($ambil);
                            $subtotal = $pecah['harga'] * $jumlah;
                        ?>
                        <tr>
                            <td align="center"><?= $nomor++; ?></td>
                            <td><?= $pecah['nama_produk']; ?></td>
                            <td>Rp <?= number_format($pecah['harga'], 0, ',', '.'); ?></td>
                            <td align="center">
                                <input type="number" name="jumlah[<?= $id_produk; ?>]" value="<?= $jumlah; ?>" min="1" style="width: 60px; padding: 5px; text-align: center;">
                            </td>
                            <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                            <td align="center">
                                <a href="keranjang.php?hapus=<?= $id_produk; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php 
                        $total_belanja += $subtotal;
                        endforeach; 
                        ?>
                    </tbody>
                    <tfoot>
                        <tr style="font-weight: bold; background: #eee;">
                            <th colspan="4" align="right">Total Belanja</th>
                            <th colspan="2">Rp <?= number_format($total_belanja, 0, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>

                <div style="margin-top: 20px; text-align: right;">
                    <button type="submit" name="update_keranjang" class="btn-tambah" style="background: #f39c12; border: none; cursor: pointer; color: white; padding: 10px 15px; border-radius: 5px; font-weight: bold;">
                        🔄 Perbarui Keranjang
                    </button>
                    
                    <a href="menu.php" class="btn-tambah" style="background: #6ec1b8;">Tambah Kue Lagi</a>
                    <a href="checkout.php" class="btn-checkout">Lanjut ke Checkout</a>
                </div>
            </form>

        <?php endif ?>
    </div>
</section>

</body>
</html>