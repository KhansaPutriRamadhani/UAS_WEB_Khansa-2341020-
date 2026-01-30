<?php
session_start();
include 'koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['submit'])) {
    $nama    = $_POST['nama'];
    $alamat  = $_POST['alamat'];
    $no_hp  = $_POST['no_tlp']; 
    $bayar   = $_POST['bayar'];
    $tgl     = date("Y-m-d H:i:s"); // Format untuk kolom tgl_transaksi

    // A. Simpan ke Tabel PEMBELI
    $q_pembeli = "INSERT INTO pembeli (nama_pembeli, alamat, no_hp) VALUES ('$nama', '$alamat', '$no_hp')";
    //mysqli_query($conn, $q_pembeli);
    if(!mysqli_query($conn, $q_pembeli)){
        die("Error Pembeli:". mysqli_error($conn));
    }
    $id_pembeli = mysqli_insert_id($conn);
    // B. Hitung Total & Jumlah Produk untuk Tabel TRANSAKSI
    $total_bayar = 0;
    $jumlah_produk = 0;
    foreach ($_SESSION['keranjang'] as $id => $jumlah) {
        $ambil = mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk='$id'");
        $p = mysqli_fetch_assoc($ambil);
        $total_bayar += ($p['harga'] * $jumlah);
        $jumlah_produk += $jumlah;
    }

    // C. Simpan ke Tabel TRANSAKSI (Nama kolom harus persis!)
    $q_transaksi = "INSERT INTO transaksi (id_pembeli, jumlah_produk, total_bayar, metode_pembayaran, tgl_transaksi) 
                    VALUES ('$id_pembeli', '$jumlah_produk', '$total_bayar', '$bayar', '$tgl')";
    
    if (mysqli_query($conn, $q_transaksi)) {
        $id_transaksi = mysqli_insert_id($conn);

        // D. Simpan ke Tabel DETAIL_TRANSAKSI & Update STOK
        foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
            $ambil_p = mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk='$id_produk'");
            $dt = mysqli_fetch_assoc($ambil_p);
            $sub_total = $dt['harga'] * $jumlah;

            // Simpan detail per item
            mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, sub_total) 
                                 VALUES ('$id_transaksi', '$id_produk', '$jumlah', '$sub_total')");
            
            // Update stok produk
            mysqli_query($conn, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'");
        }
        

        // Bagian akhir proses simpan di checkout.php
        unset($_SESSION['keranjang']);
        echo "<script>alert('Pesanan Berhasil Diproses!'); location='nota.php?id=$id_transaksi';</script>";
    } else {
        // Tampilkan error jika query transaksi gagal
        echo "Error: " . mysqli_error($conn);
    }
}
?>
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - SweetCake Bakery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🛒 Checkout Pesanan</h1>
    <nav>
        <a href="menu.php">Kembali Belanja</a>
        <a href="keranjang.php">Lihat Keranjang</a>
    </nav>
</header>

<section class="container">
    <div class="box">
        <h2>Konfirmasi Pengiriman</h2>
        <form method="post">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" placeholder="Masukkan nama Anda" required style="width:100%; padding:10px; margin:10px 0;">

            <label>Alamat Pengiriman:</label>
            <textarea name="alamat" placeholder="Alamat lengkap rumah" required style="width:100%; padding:10px; margin:10px 0;"></textarea>

            <label>No Telpon:</label>
            <textarea name="no_tlp" placeholder="Nomor aktif anda" required style="width:100%; padding:10px; margin:10px 0;"></textarea>


            <label>Metode Pembayaran:</label>
            <select name="bayar" style="width:100%; padding:10px; margin:10px 0;">
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="Dana/Gopay">Dana/Gopay</option>
                <option value="COD">COD (Bayar di Tempat)</option>
            </select>

            <button type="submit" name="submit" class="btn-tambah" style="width:100%; margin-top:20px;">Konfirmasi & Kirim Pesanan</button>
        </form>
    </div>
</section>

</body>
</html>