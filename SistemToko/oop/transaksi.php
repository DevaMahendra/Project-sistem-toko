<?php

class Transaksi {

    public $id_transaksi;
    public $id_produk;
    public $jumlah;
    public $total;

    function simpanTransaksi($koneksi){
        mysqli_query($koneksi,"INSERT INTO transaksi VALUES('$this->id_transaksi','$this->id_produk','$this->jumlah','$this->total')");
    }

}

?>