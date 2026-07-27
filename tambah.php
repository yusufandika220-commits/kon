<?php
if(isset($_POST['simpan'])){
    include "koneksi.php"; 

    $nama_gambar = $_FILES['gambar']['name'];
    $lokasi_gambar = 'images/';

    move_uploaded_file($_FILES['gambar']['tmp_name'], $lokasi_gambar.$nama_gambar);
    
    $query = "INSERT INTO produk (nama_produk, harga, gambar, stok) VALUES ('$_POST[nama_produk]', $_POST[harga], '$nama_gambar', $_POST[stok])";
    $eksekusi = mysqli_query($koneksi, $query); 
    if($eksekusi){
        header("location:index.php");
    }
}
?>
<html>
    <head>
        
       
</html>
<?php
?> <title>Tambah Produk</title>
    </head>
    <body>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="text" name="nama_produk" placeholder="Nama Produk">
            <input type="number" name="harga" placeholder="Harga">
            <input type="file" name="gambar" required>
            <input type="number" name="stok" placeholder="Stok">
            <input type="submit" name="simpan" value="Simpan">
        </form>
    </body>
    <footer>

    </footer>