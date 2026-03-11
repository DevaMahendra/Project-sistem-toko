<?php
include "../koneksi.php";

$data = mysqli_query($conn,"
SELECT transaksi.*, produk.nama_produk 
FROM transaksi 
JOIN produk ON transaksi.id_produk=produk.id
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Transaksi</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.container{
width:900px;
margin:40px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
text-align:center;
}

.btn{
padding:8px 15px;
text-decoration:none;
border-radius:5px;
color:white;
font-size:14px;
margin-right:5px;
}

.tambah{background:#28a745;}
.edit{background:#ffc107;color:black;}
.hapus{background:#dc3545;}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th{
background:#007bff;
color:white;
padding:10px;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
}

</style>

</head>

<body>

<div class="container">

<h2>Data Transaksi</h2>

<a href="tambah_transaksi.php" class="btn tambah">+ Tambah Transaksi</a>

<table>

<tr>
<th>No</th>
<th>Produk</th>
<th>Jumlah</th>
<th>Total</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_array($data)){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $d['nama_produk']; ?></td>
<td><?php echo $d['jumlah']; ?></td>
<td><?php echo $d['total']; ?></td>

<td>

<a href="edit_transaksi.php?id=<?php echo $d['id']; ?>" class="btn edit">Edit</a>

<a href="hapus_transaksi.php?id=<?php echo $d['id']; ?>" 
class="btn hapus"
onclick="return confirm('Yakin ingin hapus?')">Hapus</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>