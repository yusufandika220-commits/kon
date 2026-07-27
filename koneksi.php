<?php
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'projek_tiga';

    $koneksi = mysqli_connect($host, $username, $password, $database);

    if(!$koneksi) {
        die ("Koneksi Error");    
    }

?>