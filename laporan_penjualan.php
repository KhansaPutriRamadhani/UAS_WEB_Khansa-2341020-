<?php
session_start();
include 'koneksi.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📊 Update Penjualan SweetCake</h1>
    <nav>
        <a href="tambah_produk.php">Kelola Produk</a>
        <a href="logout.php" style="color:red;">Logout</a>
    </nav>
</header>

<section class="container">
    <div class="box">
        <h2>Daftar Transaksi Masuk</h2>
        <table border="1" cellpadding="10" width="100%" style="border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background-color: #48a79d; color: white;">
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Total Bayar</th>
                    <th>Metode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Query disesuaikan dengan kolom tgl_transaksi
                $ambil = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tgl_transaksi DESC");
                
                // Cek apakah query berhasil agar tidak muncul Fatal Error lagi
                if (!$ambil) {
                    die("Gagal mengambil data: " . mysqli_error($conn));
                }

                if (mysqli_num_rows($ambil) == 0) {
                    echo "<tr><td colspan='6' style='text-align:center;'>Belum ada data transaksi.</td></tr>";
                }

                while($pecah = mysqli_fetch_assoc($ambil)){
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>#TRX-<?= $pecah['id_transaksi']; ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($pecah['tgl_transaksi'])); ?></td>
                    <td>Rp <?= number_format($pecah['total_bayar'], 0, ',', '.'); ?></td>
                    <td><?= $pecah['metode_pembayaran']; ?></td>
                    <td>
                        <a href="detail_penjualan.php?id=<?= $pecah['id_transaksi']; ?>" class="btn-tambah" style="font-size: 12px; padding: 5px;">Detail</a>
                        <a href="edit_pembeli.php?id=<?= $pecah['id_transaksi']; ?>" style="background: orange; color: white; padding: 5px; text-decoration:none;">Edit</a>
                    </td>
                    
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

</body>
</html>