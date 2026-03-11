<?php
include "../koneksi.php";

if(isset($_POST['simpan'])){

$id_produk = $_POST['produk'];
$jumlah = $_POST['jumlah'];

$produk = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id='$id_produk'"));

$total = $produk['harga'] * $jumlah;

mysqli_query($conn,"INSERT INTO transaksi(id_produk,jumlah,total)
VALUES('$id_produk','$jumlah','$total')");

header("location:transaksi.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<style>

body{
font-family:Arial;
background:#ecf0f1;
}

.form{
width:400px;
margin:auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0px 0px 10px #ccc;
}

input,select{
width:100%;
padding:10px;
margin-top:10px;
}

button{
margin-top:15px;
padding:10px;
background:#27ae60;
border:none;
color:white;
width:100%;
}

</style>

</head>
<body>

<div class="form">

<h3>Tambah Transaksi</h3>

<form method="POST">

<select name="produk">

<?php
$p=mysqli_query($conn,"SELECT * FROM produk");
while($pr=mysqli_fetch_assoc($p)){
?>

<option value="<?php echo $pr['id']; ?>">
<?php echo $pr['nama_produk']; ?>
</option>

<?php } ?>

</select>

<input type="number" name="jumlah" placeholder="Jumlah">

<button name="simpan">Simpan</button>

</form>

</div>

</body>
</html>