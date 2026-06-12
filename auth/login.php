<?php
require '../functions.php';

if(isset($_POST['login'])){
    $result = login($_POST);

    if($result){
        if($result == 'admin'){
            header("Location: ../pages/admin.php");
        } else {
            header("Location: ../pages/user.php");
        }
        exit;
    } else {
        echo "<script>alert('Login gagal!')</script>";
    }
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">
<h2>Login</h2>

<form method="post">
    <input type="text" name="username" placeholder="Nama Akun / Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <div class="button-group">
        <button name="login">Login</button>
        <button name="register" type="button" onclick="window.location.href='register.php'">Register</button>
    </div>
    
</form>

    <button name="back" type="button" onclick="window.location.href='../index.php'" class="btn-back">Kembali</button>
</div>