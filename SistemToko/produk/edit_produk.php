<?php
$conn = mysqli_connect("localhost","root","","db_toko");

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

$nama = $_POST['nama'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

mysqli_query($conn,"UPDATE produk SET
nama_produk='$nama',
harga='$harga',
stok='$stok'
WHERE id='$id'
");

header("location:produk.php");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Produk</title>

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
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
padding:10px;
background:#3498db;
border:none;
color:white;
border-radius:5px;
width:100%;
cursor:pointer;
}

button:hover{
background:#2980b9;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Produk</h2>

<form method="POST">

<input type="text" name="nama" value="<?php echo $d['nama_produk']; ?>">

<input type="number" name="harga" value="<?php echo $d['harga']; ?>">

<input type="number" name="stok" value="<?php echo $d['stok']; ?>">

<button type="submit" name="update">Update</button>

</form>

</div>

</body>
</html>