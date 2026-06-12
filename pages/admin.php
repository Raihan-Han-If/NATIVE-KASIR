<?php
require '../functions.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="navbar">
    <h2>Halaman Admin</h2>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="dashboard">
    <div class="card-admin">
        <h3>Kelola produk</h3>
        <a href="../produk/index.php" class="btn">Masuk</a>
    </div>
</div>