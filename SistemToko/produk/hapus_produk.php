<?php

$conn = mysqli_connect("localhost","root","","db_toko");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM produk WHERE id='$id'");

header("location:produk.php");

?>