<?php

class Pelanggan {

    public $id_pelanggan;
    public $nama_pelanggan;
    public $alamat;

    function tambahPelanggan($koneksi){
        mysqli_query($koneksi,"INSERT INTO pelanggan VALUES('$this->id_pelanggan','$this->nama_pelanggan','$this->alamat')");
    }

}

?>