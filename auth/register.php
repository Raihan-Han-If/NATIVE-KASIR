<?php
require '../functions.php';

if(isset($_POST['register'])){
    if(register($_POST) > 0){
        echo "
        <script>
        alert('Register berhasil');
        location='login.php?role=user'
        </script>";
    }
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">
<h2>Register</h2>

<form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
    
    <button name="register">Register</button>
</form>

    <button name="back" type="button" onclick="window.location.href='../index.php'" class="btn-back">Kembali</button>
</div>