<?php
include "../koneksi.php";

$data = mysqli_query($conn,"
SELECT transaksi.*, pelanggan.nama, produk.nama_produk
FROM transaksi
LEFT JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id
LEFT JOIN produk ON transaksi.id_produk = produk.id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Transaksi</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
}

.container{
width:85%;
margin:auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px #ccc;
}

h2{
text-align:center;
color:#2c3e50;
}

.btn{
padding:7px 12px;
text-decoration:none;
border-radius:5px;
color:white;
}

.tambah{background:#27ae60;}
.edit{background:#f39c12;}
.hapus{background:#e74c3c;}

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
}

tr:nth-child(even){
background:#f2f2f2;
}

</style>
</head>

<body>

<div class="container">

<h2>DATA TRANSAKSI</h2>

<a href="tambah_transaksi.php" class="btn tambah">+ Tambah Transaksi</a>

<table border="1">

<tr>
<th>No</th>
<th>Pelanggan</th>
<th>Produk</th>
<th>Jumlah</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_array($data)){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $d['nama']; ?></td>
<td><?php echo $d['nama_produk']; ?></td>
<td><?php echo $d['jumlah']; ?></td>

<td>

<a href="edit_transaksi.php?id=<?php echo $d['id']; ?>" class="btn edit">Edit</a>

<a href="hapus_transaksi.php?id=<?php echo $d['id']; ?>"
class="btn hapus"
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