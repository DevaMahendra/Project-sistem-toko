<?php
$conn = mysqli_connect("localhost","root","","db_toko");

if(!$conn){
    die("Koneksi database gagal");
}

$data = mysqli_query($conn,"SELECT * FROM produk");
?>