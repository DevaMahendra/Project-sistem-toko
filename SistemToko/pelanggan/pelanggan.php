<?php
include "koneksi.php";

/* TAMBAH DATA */
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];

    mysqli_query($conn,"INSERT INTO pelanggan VALUES(null,'$nama','$alamat','$telp')");
}

/* EDIT DATA */
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];

    mysqli_query($conn,"UPDATE pelanggan 
        SET nama='$nama', alamat='$alamat', telp='$telp'
        WHERE id_pelanggan='$id'");
}

/* HAPUS DATA */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn,"DELETE FROM pelanggan WHERE id_pelanggan='$id'");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Pelanggan</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
}

.container{
width:800px;
margin:auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0px 0px 10px rgba(0,0,0,0.2);
}

h2{
text-align:center;
}

input{
width:100%;
padding:8px;
margin:5px 0;
}

button{
padding:8px 15px;
border:none;
background:#3498db;
color:white;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#2980b9;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table th,table td{
border:1px solid #ddd;
padding:10px;
text-align:center;
}

table th{
background:#3498db;
color:white;
}

.hapus{
background:red;
}

.edit{
background:orange;
}

</style>

</head>

<body>

<div class="container">

<h2>DATA PELANGGAN</h2>

<!-- FORM TAMBAH -->
<form method="POST">

<input type="text" name="nama" placeholder="Nama Pelanggan" required>
<input type="text" name="alamat" placeholder="Alamat" required>
<input type="text" name="telp" placeholder="No Telepon" required>

<button type="submit" name="tambah">Tambah</button>

</form>

<!-- TABEL DATA -->

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Alamat</th>
<th>Telepon</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM pelanggan");

$no=1;

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $d['nama']; ?></td>
<td><?php echo $d['alamat']; ?></td>
<td><?php echo $d['telp']; ?></td>

<td>

<a href="hapus_pelanggan.php?id=<?php echo $data['id']; ?>">Hapus</a>
<button class="hapus">Hapus</button>
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>