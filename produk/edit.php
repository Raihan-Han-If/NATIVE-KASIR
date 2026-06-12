<?php
require '../functions.php';

$id = $_GET['id'];
$data = query("SELECT * FROM produk WHERE id=$id")[0];

if(isset($_POST['submit'])){
    $_POST['id'] = $id;

    if(edit($_POST, $_FILES) > 0){
        echo "
        <script>
        alert('Berhasil diupdate');
        location='index.php'
        </script>";
    }
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">
<h2>Edit Produk</h2>

<form method="post" enctype="multipart/form-data">
<input type="text" name="nama" placeholder="Nama Produk" value="<?= $data['nama']; ?>"><br>
    <input type="text" name="jenis" placeholder="Jenis" value="<?= $data['jenis']; ?>"><br>
    <input type="number" name="stok" placeholder="Stok" value="<?= $data['stok']; ?>"><br>
    <input type="number" name="harga" placeholder="Harga" value="<?= $data['harga']; ?>"><br>
    <input type="file" name="foto"><br>

    <div class="button-row">
        <button class="btn-login" name="submit">
            Edit
        </button>

        <button class="btn-back" type="button" onclick="window.location.href='index.php'">
            Kembali
        </button>
    </div>

</form>
</div>