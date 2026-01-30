<?php
session_start();
include 'koneksi.php';

// Ambil ID Transaksi dari URL
$id_transaksi = $_GET['id'];

// 1. Ambil data utama transaksi dan pembeli
$ambil_transaksi = mysqli_query($conn, "SELECT * FROM transaksi 
    JOIN pembeli ON transaksi.id_pembeli = pembeli.id_pembeli 
    WHERE transaksi.id_transaksi = '$id_transaksi'");
$detail = mysqli_fetch_assoc($ambil_transaksi);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan - SweetCake</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📋 Detail Pesanan #TRX-<?= $id_transaksi; ?></h1>
    <nav>
        <a href="laporan_penjualan.php">Kembali ke Laporan</a>
    </nav>
</header>

<section class="container">
    <div class="box">
        <h3>Data Pelanggan</h3>
        <p><strong>Nama:</strong> <?= $detail['nama_pembeli']; ?></p>
        <p><strong>Alamat:</strong> <?= $detail['alamat']; ?></p>
        <p><strong>Telepon:</strong> <?= $detail['no_hp']; ?></p>
        <p><strong>Tanggal:</strong> <?= date('d-m-Y H:i', strtotime($detail['tgl_transaksi'])); ?></p>
        <hr>

        <h3>Rincian Barang</h3>
        <table border="1" cellpadding="10" width="100%" style="border-collapse: collapse;">
            <thead>
                <tr style="background:#48a79d; color:white;">
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $nomor = 1;
                // 2. Query untuk mengambil item yang dibeli (JOIN detail_transaksi & produk)
                $ambil_item = mysqli_query($conn, "SELECT * FROM detail_transaksi 
                    JOIN produk ON detail_transaksi.id_produk = produk.id_produk 
                    WHERE detail_transaksi.id_transaksi = '$id_transaksi'");
                
                while($item = mysqli_fetch_assoc($ambil_item)):
                ?>
                <tr>
                    <td><?= $nomor++; ?></td>
                    <td><?= $item['nama_produk']; ?></td>
                    <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                    <td><?= $item['jumlah']; ?></td>
                    <td>Rp <?= number_format($item['sub_total'], 0, ',', '.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" style="text-align:right;">Total Bayar:</th>
                    <th>Rp <?= number_format($detail['total_bayar'], 0, ',', '.'); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</section>

</body>
</html>