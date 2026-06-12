<?php
require '../functions.php';

if($_SESSION['role'] != 'user'){
    header("Location: ../auth/login.php");
    exit;
}

$data = query("SELECT * FROM produk");
?>

<link rel="stylesheet" href="../css/style.css">

<div class="navbar">
    <h2>Produk</h2>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="produk-container">
<?php foreach($data as $row): ?>
    <div class="card-produk">
        <img src="../img/<?= htmlspecialchars($row['foto']); ?>" alt="">

        <div class="card-produk-content">
            <h2><?= htmlspecialchars($row['nama']); ?></h2>
            <p>Jenis : <?= htmlspecialchars($row['jenis']); ?></p>
            <span class="stock">Stok : <?= htmlspecialchars($row['stok']); ?>
            </span>
            <h3>Rp <?= number_format($row['harga'],0,',','.'); ?></h3>
            <button class="btn-beli">Beli</button>
        </div>

    </div>
<?php endforeach; ?>
</div>