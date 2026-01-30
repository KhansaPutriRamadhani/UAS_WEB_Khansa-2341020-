<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // 1. Ambil data admin berdasarkan username
    $ambil = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    
    // 2. Hitung jumlah data yang ditemukan
    $akun_cocok = mysqli_num_rows($ambil);

    if ($akun_cocok == 1) {
        // 3. Jika cocok, simpan data admin ke session
        $_SESSION['admin'] = mysqli_fetch_assoc($ambil);
        
        echo "<script>alert('Login Berhasil! Selamat Datang Admin.');</script>";
        echo "<script>location='tambah_produk.php';</script>";
        exit;
    } else {
        // 4. Jika gagal
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Penjual - SweetCake</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Tambahan style agar form lebih rapi */
        .box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        /* dibawah login
        <nav>
            <a href="index.php">Kembali ke Toko</a>
        </nav>
        */
    </style>
</head>
<body>
    <header>
        <h1>LOGIN</h1>
    </header>

    <section class="container">
        <div class="box" style="max-width: 400px; margin: 50px auto; padding: 30px;">
            <h2 style="text-align: center;">Login Verifikasi</h2>
            
            <?php if(isset($error)): ?>
                <div style="background: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                    Username atau Password Salah!
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <label>Username:</label>
                <input type="text" name="username" placeholder="Masukkan Username" required autofocus>
                
                <label>Password:</label>
                <input type="password" name="password" placeholder="Masukkan Password" required>
                
                <button type="submit" name="login" class="btn-tambah" style="width:100%; cursor: pointer; font-weight: bold; margin-top: 10px;">
                    MASUK
                </button>
            </form>
        </div>
    </section>
</body>
</html>