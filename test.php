<?php
//menampilkan seluruh produk yang ada dalam database
//1. koneksikan antara php dengan database
include 'koneksi.php';

//2. lakukan query pada database untuk menanmpilkan data pada tabel produk
$query = "SELECT * FROM produk";

//3. eksekusi query
$eksekusi = mysqli_query($koneksi, $query);

//4. menampilkan hasil eksekusi
$data = mysqli_fetch_all($eksekusi, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Produk</title>
</head>
<body>
    <h1>TEST DATA PRODUK</h1>

    <h2>Daftar Produk:</h2>
    <?php
    foreach($data as $dt){
        echo $dt['nama_produk']. "<br>";
    }
    ?>

    <h2>Tabel Produk Lengkap:</h2>
    <table border=1>
        <thead>
            <tr>
                <th>ID Produk</th>
                <th>ID Kategori</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach($data as $dt) {
            ?>
            <tr>
                <td><?php echo $dt['id_produk'] ?></td>
                <td><?php echo $dt['id_kategori'] ?></td>
                <td><?php echo $dt['nama_produk'] ?></td>
                <td>Rp <?php echo number_format($dt['harga'], 0, ',', '.') ?></td>
                <td>
                    <?php 
                    if(!empty($dt['gambar'])) {
                        echo '<img src="images/'.$dt['gambar'].'" width="100px">';
                    } else {
                        echo 'No Image';
                    }
                    ?>
                </td>
                <td><?php echo $dt['stok'] ?></td>
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>
</body>
</html>