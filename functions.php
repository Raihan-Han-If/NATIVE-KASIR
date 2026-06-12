<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "kasir");

// QUERY
function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

// LOGIN
function login($data){
    global $conn;
    $username = $data['username'];
    $password = $data['password'];
    $query = "SELECT * FROM users 
                WHERE username='$username' 
                OR email='$username'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) === 1){
        $user = mysqli_fetch_assoc($result);

        if($user['password'] == $password){
            $_SESSION['role'] = $user['role'];
            return $user['role'];
        }
    }

    return false;
}

// REGISTER
function register($data){
    global $conn;
    $username = htmlspecialchars($data["username"]);
    $email = htmlspecialchars($data["email"]);
    $password = $data["password"];
    $confirm_password = $data["confirm_password"];

    if($password != $confirm_password){
        echo "
        <script>
        alert('Konfirmasi password tidak sesuai!');
        </script>
        ";
        return false;
    }

    mysqli_query($conn, "INSERT INTO users VALUES(
        '',
        '$username',
        '$email',
        '$password',
        'user'
    )");

    return mysqli_affected_rows($conn);
}

// TAMBAH
function tambah($data, $file){
    global $conn;
    $nama = htmlspecialchars($data['nama']);
    $jenis = htmlspecialchars($data['jenis']);
    $stok = htmlspecialchars($data['stok']);
    $harga = htmlspecialchars($data['harga']);
    $namaFile = $file['foto']['name'];
    $tmp = $file['foto']['tmp_name'];
    move_uploaded_file($tmp, "../img/" . $namaFile);
    mysqli_query($conn, "INSERT INTO produk VALUES(
    '',
    '$nama',
    '$jenis',
    '$stok',
    '$harga',
    '$namaFile'
    )");

    return mysqli_affected_rows($conn);
}

// EDIT
function edit($data, $file){
    global $conn;
    $id = $data['id'];
    $nama = $data['nama'];
    $jenis = $data['jenis'];
    $stok = $data['stok'];
    $harga = $data['harga'];
    $namaFile = $file['foto']['name'];
    $tmp = $file['foto']['tmp_name'];

    if($namaFile){
        move_uploaded_file($tmp, "../img/" . $namaFile);
        $foto = ", foto='$namaFile'";
    } else {
        $foto = "";
    }

    mysqli_query($conn, "UPDATE produk SET
        nama='$nama',
        jenis='$jenis',
        stok='$stok',
        harga='$harga'
        $foto
        WHERE id=$id
    ");

    return mysqli_affected_rows($conn);
}

// HAPUS
function hapus($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
    return mysqli_affected_rows($conn);
}