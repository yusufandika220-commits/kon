<?php
    include "../koneksi.php";
    $query = "SELECT * FROM produk WHERE id_produk = $_GET[id]";
    $eksekusi = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($eksekusi);

    if(isset($_POST['simpan'])){
        if($_FILES['gambar']['name'] != "") {
            $nama_gambar = $_FILES['gambar']['name'];
            $lokasi_gambar = 'images/';
            move_uploaded_file($_FILES['gambar']['tmp_name'], $lokasi_gambar.$nama_gambar);
        } else {
            $nama_gambar = $data['gambar'];
        }
        $query = "UPDATE produk SET nama_produk = '$_POST[nama]', harga = $_POST[harga],  gambar = '$nama_gambar', stok = $_POST[stok], kategori = $_POST[kategori] WHERE id = $_POST[id]";
        $eksekusi = mysqli_query($koneksi, $query); 
        if($eksekusi){
            header("location:index.php");
        }
    } 
?>
<html>
    <head>

    </head>
    <body>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden"name="id_produk" value="<?php echo $data['id_produk'] ?>">
            <input type="hidden"name="id_kategori" value="<?php echo $data['id_kategori'] ?>">
            <input type="text" name="nama" value="<?php echo $data['nama_produk'] ?>">
            <input type="number" name="harga" value="<?php echo $data['harga'] ?>">
            <input type="file" name= "gambar">
            <input type="number" name= stok value="<?php echo $data['stok'] ?>">
            <input type="submit" name="simpan" value="simpan">
        </form>

    </body>
</html>