<?php
require '../functions.php';

if(isset($_POST['submit'])){
    if(tambah($_POST, $_FILES) > 0){
        echo "
        <script>
        alert('Data ditambah');
        location='index.php'
        </script>";
    }
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">
<h2>Tambah Produk</h2>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="nama" placeholder="Nama Produk">
    <input type="text" name="jenis" placeholder="Jenis">
    <input type="number" name="stok" placeholder="Stok">
    <input type="number" name="harga" placeholder="Harga">
    <input type="file" name="foto">
    
    <div class="button-row">
        <button class="btn-login" name="submit">
            Tambah
        </button>

       <button class="btn-back" type="button" onclick="window.location.href='index.php'">
            Kembali
        </button>
    </div>

</form>
</div>