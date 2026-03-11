<?php
$conn = mysqli_connect("localhost","root","","db_toko");

if(isset($_POST['simpan'])){

$nama = $_POST['nama'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

mysqli_query($conn,"INSERT INTO produk VALUES(NULL,'$nama','$harga','$stok')");

header("location:produk.php");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Produk</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
}

.container{
width:400px;
margin:auto;
background:white;
padding:20px;
margin-top:100px;
border-radius:10px;
}

input{
width:100%;
padding:8px;
margin:8px 0;
}

button{
padding:10px;
background:#2ecc71;
border:none;
color:white;
border-radius:5px;
width:100%;
}

</style>

</head>

<body>

<div class="container">---

<h2>Tambah Produk</h2>

<form method="POST">

<input type="text" name="nama" placeholder="Nama Produk" required>

<input type="number" name="harga" placeholder="Harga" required>

<input type="number" name="stok" placeholder="Stok" required>

<button type="submit" name="simpan">Simpan</button>

</form>

</div>

</body>
</html>