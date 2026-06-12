<?php
require '../functions.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../pages/user.php");
    exit;
}

$data = query("SELECT * FROM produk");
?>

<link rel="stylesheet" href="../css/style.css">

<div class="navbar">
    <h2>Halaman Admin</h2>
    <div class="nav-right">
        <a href="../pages/admin.php">
            Kembali
        </a>

        <a href="../auth/logout.php">
            Logout
        </a>
    </div>
</div>

<div class="container-wide">
    <a class="btn-tambah" href="tambah.php">
    Tambah Produk
    </a>

    <table class="table-modern">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>

        <?php foreach($data as $row): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['jenis']; ?></td>
            <td><?= $row['stok']; ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
            <td>
                <?php if($row['foto']): ?>
                    <img src="../img/<?= htmlspecialchars($row['foto']); ?>" width="80">
                <?php endif; ?>
            </td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="edit">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>" class="delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>