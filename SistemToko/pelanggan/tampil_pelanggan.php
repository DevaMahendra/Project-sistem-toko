<?php
include "../koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM pelanggan");

if(!$data){
    die("Query Error : ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Pelanggan</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.container{
width:800px;
margin:40px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
text-align:center;
margin-bottom:20px;
}

.btn{
padding:8px 15px;
text-decoration:none;
border-radius:5px;
color:white;
font-size:14px;
margin-right:5px;
}

.tambah{
background:#28a745;
}

.edit{
background:#ffc107;
color:black;
}

.hapus{
background:#dc3545;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table th{
background:#007bff;
color:white;
padding:10px;
}

table td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
}

tr:hover{
background:#f5f5f5;
}

</style>

</head>

<body>

<div class="container">

<h2>Data Pelanggan</h2>

<a href="tambah_pelanggan.php" class="btn tambah">+ Tambah Pelanggan</a>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Alamat</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $d['nama']; ?></td>
<td><?php echo $d['alamat']; ?></td>

<td>

<a href="edit_pelanggan.php?id=<?php echo $d['id']; ?>" class="btn edit">Edit</a>

<a href="hapus_pelanggan.php?id=<?php echo $d['id']; ?>" 
class="btn hapus"
onclick="return confirm('Yakin ingin hapus data?')">Hapus</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>