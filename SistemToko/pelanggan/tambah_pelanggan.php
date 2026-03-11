<?php
include "../koneksi.php";

if(isset($_POST['simpan'])){

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];

mysqli_query($conn,"INSERT INTO pelanggan VALUES('','$nama','$alamat')");

header("location:tampil_pelanggan.php");
}
?>

<h2>Tambah Pelanggan</h2>

<form method="POST">

Nama <br>
<input type="text" name="nama" required>
<br><br>

Alamat <br>
<input type="text" name="alamat" required>
<br><br>

<button type="submit" name="simpan">Simpan</button>

</form>