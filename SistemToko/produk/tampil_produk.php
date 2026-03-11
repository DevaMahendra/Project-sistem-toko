<?php
$conn = mysqli_connect("localhost","root","","db_toko");
$query = mysqli_query($conn,"SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Produk</title>

<style>

body{
font-family: Arial;
background:#f4f6f9;
}

.container{
width:80%;
margin:auto;
}

h2{
text-align:center;
}

table{
border-collapse:collapse;
width:100%;
background:white;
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

tr:hover{
background:#f1f1f1;
}

.btn{
padding:7px 12px;
color:white;
text-decoration:none;
border-radius:4px;
font-size:14px;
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

.btn:hover{
opacity:0.8;
}

</style>

</head>

<body>

<div class="container">

<h2>Data Produk</h2>

<a href="tambah_produk.php" class="btn tambah">+ Tambah Produk</a>

<br><br>

<table>

<tr>
<th>No</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;

while($data = mysqli_fetch_assoc($query)){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $data['nama_produk']; ?></td>
<td><?php echo $data['harga']; ?></td>
<td><?php echo $data['stok']; ?></td>
<td>

<a class="btn edit" href="edit_produk.php?id=<?php echo $data['id']; ?>">Edit</a>

<a class="btn hapus"
href="hapus_produk.php?id=<?php echo $data['id']; ?>"
onclick="return confirm('Yakin hapus data?')">

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>