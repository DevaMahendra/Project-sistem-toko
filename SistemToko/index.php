<?php
include 'koneksi.php';

$produk = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM produk"));
$pelanggan = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pelanggan"));
$transaksi = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM transaksi"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link rel="stylesheet" href="css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="sidebar">

<h2>MyStore</h2>

<a href="index.php">Dashboard</a>
<a href="produk/tampil_produk.php">Data Produk</a>
<a href="pelanggan/tampil_pelanggan.php">Data Pelanggan</a>
<a href="transaksi/tampil_transaksi.php">Transaksi</a>

</div>

<div class="content">

<div class="header mb-4">
<h3>Dashboard</h3>
</div>

<div class="row">

<div class="col-md-4">
<div class="card text-center shadow">
<div class="card-body">
<h5>Total Produk</h5>
<h2><?php echo $produk; ?></h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-center shadow">
<div class="card-body">
<h5>Total Pelanggan</h5>
<h2><?php echo $pelanggan; ?></h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-center shadow">
<div class="card-body">
<h5>Total Transaksi</h5>
<h2><?php echo $transaksi; ?></h2>
</div>
</div>
</div>

</div>

<div class="card mt-4 p-3">

<h4>Selamat Datang di Sistem Informasi Toko</h4>

<p>Gunakan menu di samping untuk mengelola data produk, pelanggan, dan transaksi.</p>

</div>

</div>

</body>
</html>

