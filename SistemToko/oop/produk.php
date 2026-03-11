<?php

class Produk {

    public $id_produk;
    public $nama_produk;
    public $harga;
    public $stok;

    function tambahProduk($koneksi){
        mysqli_query($koneksi,"INSERT INTO produk VALUES('$this->id_produk','$this->nama_produk','$this->harga','$this->stok')");
    }

}

?>