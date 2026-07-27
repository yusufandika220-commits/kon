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
        <title>Ikaa Dessert</title>

        <!-- Fonts  -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,400;0,500;0,700;1,700&display=swap" rel="stylesheet">
        
        <!-- Feather Icons -->
        <script src="https://unpkg.com/feather-icons"></script>


        <!-- My Style -->
        <link rel="stylesheet" href="css/test.css">
        
    </head>
    <body>

        <!-- Navbar start -->
        <nav class="navbar">
            <a href="#" class="navbar-logo">Ikaa<span>Dessert</span>.</a>

            <div class="navbar-nav">
                <a href="#home">Home</a>
                <a href="#about">Tentang Kami</a>
                <a href="#menu">Menu</a>
                <a href="#contact">Kontak</a>
            </div>

            <div class="navbar-extra">
                <a href="#" id="search"><i data-feather="search"></i></a>
                <a href="#" id="shopping-cart"><i data-feather="shopping-cart"></i></a>
                <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>

            </div>
        </nav>
        <!-- Navbar end -->

        <!-- Hero Section start -->
        <section class="hero" id="home">
            <main class="content">
                <h1>Bahagia Cukup dengan yang <span>Manis</span></h1>
                <p>Satu gigitan bisa ubah harimu! Dari yang stres jadi bless</p>
                <a href="index2.php" class="cta">Lihat Menu</a>
            </main>
        </section>
        <!-- Hero Section end -->

        <!-- About Section start -->
         <section id="about" class="about">
            <h2><span>Tentang </span>Kami</h2>


            <div class="row">
                <div class="about-img">
                    <img src="images/tentang-kami.jpg"alt ="Tentang Kami">
                </div>
                <div class="about-content">
                    <h3>Kenapa harus Ikaa Dessert</h3>
                    <p>Ika Dessert lahir dari passion untuk menciptakan kebahagiaan melalui rasa manis. Kami berkomitmen menghadirkan dessert terbaik dengan menggunakan bahan-bahan pilihan berkualitas tinggi. Setiap gigitan adalah perpaduan sempurna antara cita rasa yang autentik dan sentuhan kreatif, dibuat untuk menemani momen spesial dan harimu</p>
            </div>

         </section>
        <!-- About Section end -->
        
        <!-- Menu Section start -->
        <section id="menu" class="menu">
            <h2><span>Menu </span>Kami</h2>
            <h4>Jelajahi koleksi dessert kekinian kami!</h4>
            <p>Setiap hidangan hadir untuk memanjakan lidah dan feed Instagram Anda</p>
            <div class="row">
                <div class="menu-card">
                    <img src="images/dessert1.jpg"alt="">
                    <h3 class="menu-card-title">Cupcakes & Muffins</h3>
                    <p class="menu-card-price"></p>            
                </div>
                <div class="menu-card">
                    <img src="images/dessert6.jpg" alt="">
                    <h3 class="menu-card-title">Cake Slices</h3>
                    <p class="menu-card-price"></p>            
                </div>
                <div class="menu-card">
                    <img src="images/dessert11.jpg" alt="">
                    <h3 class="menu-card-title">Dessert Cups & Jars</h3>
                    <p class="menu-card-price"></p>            
                </div>
                <div class="menu-card">
                    <img src="images/dessert16.jpg" alt="">
                    <h3 class="menu-card-title">Cookies & Biscuit</h3>
                    <p class="menu-card-price"></p>            
                </div>
                <div class="menu-card">
                    <img src="images/dessert21.jpg" alt="">
                    <h3 class="menu-card-title">Chocolate</h3>
                    <p class="menu-card-price"></p>            
                </div>
                <div class="menu-card">
                    <img src="images/dessert26.jpg" alt="">
                    <h3 class="menu-card-title">Tarts & Pies</h3>
                    <p class="menu-card-price"></p>            
                </div>
                <div class="menu-card">
                    <img src="images/dessert31.jpg" alt="">
                    <h3 class="menu-card-title">Ice Cream & Gelatto</h3>
                    <p class="menu-card-price"></p>            
                </div>
                <div class="menu-card">
                    <img src="images/dessert36.jpg" alt="">
                    <h3 class="menu-card-title">Dessert Drinks</h3>
                    <p class="menu-card-price"></p>            
                </div>
            </div>
        </section>
        <!-- Menu Section end -->

        <!-- Contact Section start -->
        <section id="contact" class="contact">
            <h2><span>Kontak </span>Kami</h2>
            <h4>Sudah siap memesan manisnya hari?</h4>
            <p>Kami sangat senang mendengar dari Anda! Jangan ragu untuk menghubungi kami untuk pemesanan, pertanyaan, atau sekadar menyapa.</p>
            
            <div class="row">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63275.69986317058!2d110.97404495!3d-7.60419879999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a18aeeb6a8c19%3A0x4027a76e35302c0!2sKaranganyar%2C%20Kec.%20Karanganyar%2C%20Kabupaten%20Karanganyar%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1763787400670!5m2!1sid!2sid" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="map"></iframe>
                    
                <form action="">
                    <div class="input-group">
                        <i data-feather="user"></i>
                        <input type="text" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="input-group">
                        <i data-feather="mail"></i>
                        <input type="email" placeholder="Email" required>
                    </div>
                    <div class="input-group">
                        <i data-feather="phone"></i>
                        <input type="tel" placeholder="No. HP" required>
                    </div>
                    <button type="submit" class="btn">Kirim Pesan</button>
                </form>
            </div>    
        </section>
        <!-- Contact Section end -->

        
        <!-- Footer start -->
        <footer>
            <div class="socials">
                <a href="#"><i data-feather="instagram"></i></a>
                <a href="#"><i data-feather="facebook"></i></a>
                <a href="#"><i data-feather="phone"></i></a>
            </div>

            <div class="links">
                <a href="#home">Home</a>
                <a href="#about">Tentang Kami</a>
                <a href="#menu">Menu</a>
                <a href="#contact">Kontak</a>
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