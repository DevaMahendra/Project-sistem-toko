<?php
$conn = mysqli_connect("localhost","root","","db_toko");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Produk</title>

<style>

body{
font-family:arial;
background:#f4f6f9;
}

.container{
width:800px;
margin:auto;
background:white;
padding:20px;
border-radius:10px;
}

h2{
text-align:center;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th{
background:#3498db;
color:white;
padding:10px;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
}

.btn{
padding:6px 12px;
text-decoration:none;
color:white;
border-radius:5px;
}

.tambah{
background:#2ecc71;
}

.edit{
background:#f39c12;
}

.hapus{
background:#e74c3c;
}

</style>

</head>

<body>

<div class="container">

<h2>Data Produk</h2>

<a class="btn tambah" href="tambah_produk.php">+ Tambah Produk</a>

<table>

<tr>
<th>ID</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php

$data = mysqli_query($conn,"SELECT * FROM produk");

while($d = mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $d['id']; ?></td>
<td><?php echo $d['nama_produk']; ?></td>
<td><?php echo $d['harga']; ?></td>
<td><?php echo $d['stok']; ?></td>

<td>

<a class="btn edit" href="edit_produk.php?id=<?php echo $d['id']; ?>">Edit</a>

<a class="btn hapus"
href="hapus_produk.php?id=<?php echo $d['id']; ?>"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>