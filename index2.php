<?php
include "koneksi.php";
$query = "SELECT * FROM produk";
$eksekusi = mysqli_query($koneksi, $query);
$data = mysqli_fetch_all($eksekusi, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Menu - Ikaa Dessert</title>

        <!-- Fonts  -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,400;0,500;0,700;1,700&display=swap" rel="stylesheet">
        
        <!-- Feather Icons -->
        <script src="https://unpkg.com/feather-icons"></script>

        <!-- My Style -->
        <link rel="stylesheet" href="css/test2.css">
        
    </head>
    <body>

        <!-- Navbar start -->
        <nav class="navbar">
            <a href="index.php" class="navbar-logo">Ikaa<span>Dessert</span>.</a>

            <div class="navbar-nav">
                <a href="index.php#home">Home</a>
                <a href="index.php#about">Tentang Kami</a>
                <a href="index2.php">Menu</a>
                <a href="index.php#contact">Kontak</a>
            </div>

            <div class="navbar-extra">
                <a href="#" id="search"><i data-feather="search"></i></a>
                <a href="#" id="shopping-cart"><i data-feather="shopping-cart"></i></a>
                <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
            </div>
        </nav>
        <!-- Navbar end -->

        <!-- Menu Section start -->
        <section class="menu" style="padding-top: 8rem;">
            <h2><span>Menu </span>Kami</h2>
            <p>Nikmati berbagai macam dessert lezat dengan bahan berkualitas</p>
            <div class="row">
            <?php foreach($data as $baris): ?>
                <div class="menu-card">
                    <img src="images/<?php echo $baris['gambar'] ?>" alt="<?php echo $baris['nama_produk'] ?>">
                    
                    <div class="menu-card-nama">
                        <h3><?php echo $baris['nama_produk'] ?></h3>
                    </div>
                    
                    <div class="menu-card-harga">
                        <p>Rp <?php echo number_format($baris['harga'], 0, ',', '.') ?></p>
                    </div>
                    
                    <div class="menu-card-stok">
                        <p>Stok: <?php echo number_format($baris['stok'], 0, ',', '.') ?></p>
                    </div>
                    
                    <div class="menu-card-actions">
                        <a href="ubah.php?id=<?php echo $baris['id_produk'] ?>">
                            <button class="btn-ubah">Ubah</button>
                        </a>
                        <a href="hapus.php?id=<?php echo $baris['id_produk'] ?>" onclick="return confirm('Yakin ingin menghapus?')">
                            <button class="btn-hapus">Hapus</button>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="add-button">
                <a href="tambah.php">
                    <button class="btn-tambah">Tambah Produk</button>
                </a>
            </div>
        </section>
        <!-- Menu Section end -->

        <!-- Footer start -->
        <footer>
            <div class="socials">
                <a href="#"><i data-feather="instagram"></i></a>
                <a href="#"><i data-feather="facebook"></i></a>
                <a href="#"><i data-feather="phone"></i></a>
            </div>

            <div class="links">
                <a href="index.php#home">Home</a>
                <a href="index.php#about">Tentang Kami</a>
                <a href="index2.php">Menu</a>
                <a href="index.php#contact">Kontak</a>
            </div>

            <div class="credit">
                <p>Created by <a href="">yusufandikaputra</a>. | &copy; 2025.</p>
            </div>
        </footer>
        <!-- Footer end -->

        <!-- Feather Icons -->
        <script>
            feather.replace();
        </script>

        <!-- JavaScript -->
        <script src="js/script.js"></script>
    </body> 
</html>