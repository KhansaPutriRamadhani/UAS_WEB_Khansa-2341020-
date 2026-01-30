<?php
session_start();
include 'koneksi.php';
$id_trx = $_GET['id'];

// Ambil data transaksi & pembeli
$ambil = mysqli_query($conn, "SELECT * FROM transaksi 
    JOIN pembeli ON transaksi.id_pembeli = pembeli.id_pembeli 
    WHERE transaksi.id_transaksi = '$id_trx'");
$detail = mysqli_fetch_assoc($ambil);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nota Pesanan - SweetCake Bakery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<section class="container">
    <div class="box">
        <h2>🎉 Pesanan Anda Sedang Diproses!</h2>
        <hr>
        <p>Terima kasih <strong><?php echo $detail['nama_pembeli']; ?></strong>,</p>
        <p>Pesanan Anda telah kami terima dan akan segera dikirim ke alamat: <br>
        <i><?php echo $detail['alamat']; ?></i></p>
        
        <table border="1" width="100%" style="border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $ambil_item = mysqli_query($conn, "SELECT * FROM detail_transaksi 
                    JOIN produk ON detail_transaksi.id_produk = produk.id_produk 
                    WHERE id_transaksi = '$id_trx'");
                while($item = mysqli_fetch_assoc($ambil_item)){
                ?>
                <tr>
                    <td><?php echo $item['nama_produk']; ?></td>
                    <td>Rp <?php echo number_format($item['harga']); ?></td>
                    <td><?php echo $item['jumlah']; ?></td>
                    <td>Rp <?php echo number_format($item['sub_total']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total Bayar</th>
                    <th>Rp <?php echo number_format($detail['total_bayar']); ?></th>
                </tr>
            </tfoot>
        </table>

        <p>Metode Pembayaran: <strong><?php echo $detail['metode_pembayaran']; ?></strong></p>
        
        <div style="margin-top: 30px;">
            <a href="menu.php" class="btn-tambah">Kembali ke Menu</a>
            <button onclick="window.print()" style="padding: 10px;">Cetak Nota</button>
        </div>
    </div>
</section>
</body>
</html>