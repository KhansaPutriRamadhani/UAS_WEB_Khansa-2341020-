<?php 
session_start();
include 'koneksi.php';
?>

<link rel="stylesheet" href="style.css">

<div class="form-box">
<h2>Login Pembeli</h2>

<form method="POST">
Username
<input type="text" name="username" required>

Password
<input type="password" name="password" required>

<button name="login">Login</button>
</form>

<p style="text-align:center; margin-top:10px;">
Belum punya akun? 
<a href="register.php">Daftar di sini</a>
</p>

<?php
if(isset($_POST['login'])){
    $cek=mysqli_query($conn,"SELECT * FROM users 
    WHERE username='$_POST[username]' 
    AND password='$_POST[password]'");

    $data=mysqli_fetch_assoc($cek);

    if($data){
        $_SESSION['id_user']=$data['id_user'];
        header("Location: index.php");
    }else{
        echo "<p style='color:red;text-align:center;'>Login gagal!</p>";
    }
}
?>
</div>
