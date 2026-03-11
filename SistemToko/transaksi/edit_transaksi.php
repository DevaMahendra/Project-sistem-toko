<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM transaksi WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

$id_pelanggan = $_POST['pelanggan'];
$id_produk = $_POST['produk'];
$jumlah = $_POST['jumlah'];

mysqli_query($conn,"UPDATE transaksi SET
id_pelanggan='$id_pelanggan',
id_produk='$id_produk',
jumlah='$jumlah'
WHERE id='$id'");

header("location:transaksi.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Transaksi</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
}

.container{
width:400px;
margin:auto;
margin-top:80px;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px #ccc;
}

h3{
text-align:center;
color:#2c3e50;
}

label{
font-weight:bold;
}

select,input{
width:100%;
padding:10px;
margin-top:5px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
background:#f39c12;
border:none;
color:white;
border-radius:5px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#e67e22;
}

.kembali{
display:block;
text-align:center;
margin-top:10px;
text-decoration:none;
color:white;
background:#3498db;
padding:8px;
border-radius:5px;
}

</style>

</head>

<body>

<div class="container">

<h3>Edit Transaksi</h3>

<form method="POST">

<label>Pelanggan</label>
<select name="pelanggan">

<?php
$p = mysqli_query($conn,"SELECT * FROM pelanggan");
while($pl = mysqli_fetch_array($p)){
?>

<option value="<?php echo $pl['id']; ?>"
<?php if($pl['id']==$d['id_pelanggan']) echo "selected"; ?>>

<?php echo $pl['nama']; ?>

</option>

<?php } ?>

</select>


<label>Produk</label>
<select name="produk">

<?php
$pr = mysqli_query($conn,"SELECT * FROM produk");
while($pd = mysqli_fetch_array($pr)){
?>

<option value="<?php echo $pd['id']; ?>"
<?php if($pd['id']==$d['id_produk']) echo "selected"; ?>>

<?php echo $pd['nama_produk']; ?>

</option>

<?php } ?>

</select>


<label>Jumlah</label>
<input type="number" name="jumlah" value="<?php echo $d['jumlah']; ?>">

<button type="submit" name="update">Update</button>

</form>

<a href="transaksi.php" class="kembali">Kembali</a>

</div>

</body>
</html>