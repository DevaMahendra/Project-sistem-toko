<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM pelanggan WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];

mysqli_query($conn,"UPDATE pelanggan SET nama='$nama', alamat='$alamat' WHERE id='$id'");

header("location:tampil_pelanggan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pelanggan</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.container{
width:400px;
margin:80px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
text-align:center;
margin-bottom:20px;
}

input{
width:100%;
padding:10px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
background:#3498db;
border:none;
color:white;
font-size:16px;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#2980b9;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Pelanggan</h2>

<form method="POST">

<input type="text" name="nama" value="<?php echo $d['nama']; ?>">

<input type="text" name="alamat" value="<?php echo $d['alamat']; ?>">

<button type="submit" name="update">Update</button>

</form>

</div>

</body>
</html>