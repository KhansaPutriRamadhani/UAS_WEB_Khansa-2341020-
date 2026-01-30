<?php
// Coba gunakan 127.0.0.1 jika localhost ditolak
$host = "127.0.0.1"; 
$user = "root";
$pass = ""; // Kosongkan jika menggunakan XAMPP standar
$db   = "dbpenjualan"; 

// Koneksi dengan tambahan port standar 3306
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Jika masih gagal, coba otomatis ke localhost biasa
    $conn = mysqli_connect("localhost", $user, $pass, $db);
    
    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }
}
// echo "Koneksi Berhasil!"; // Buka komen ini untuk tes, jika muncul tulisan ini berarti aman!
?>