<?php
session_start();

// Menghapus semua data session (Logout)
session_destroy();

echo "<script>alert('Anda telah keluar dari sistem.');</script>";
echo "<script>location='index.php';</script>";
?>