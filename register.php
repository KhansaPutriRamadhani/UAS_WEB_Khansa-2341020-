<?php include 'koneksi.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="form-box">
<h2>Daftar Pengguna</h2>

<form method="POST">
Nama
<input type="text" name="nama" required>

Username
<input type="text" name="username" required>

Password
<input type="password" name="password" required>

<button name="daftar">Daftar</button>
</form>

<p style="text-align:center; margin-top:10px;">
Sudah punya akun? 
<a href="login.php">Login</a>
</p>

<?php
if(isset($_POST['daftar'])){
    mysqli_query($conn,"INSERT INTO users(nama,username,password)
    VALUES('$_POST[nama]','$_POST[username]','$_POST[password]')");

    echo "<script>
        alert('Pendaftaran berhasil!');
        window.location='login.php';
    </script>";
}
?>
</div>
