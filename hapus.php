<?php
include "koneksi.php";
$query = "DELETE FROM produk WHERE id_produk = $_GET[id]";
$eksekusi = mysqli_query($koneksi, $query);
if($eksekusi){
    header("location:index.php");
}
