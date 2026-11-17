<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Pribadi Saya</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar">
            <h2 class="logo">Blog Pribadi Ryan Eggi Sanjaya</h2>

            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">Tentang Saya</a></li>
                <li><a href="#artikel">Artikel</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <!-- HOME -->
    <section class="hero" id="home">
        <div class="hero-content">
            <p class="welcome">SELAMAT DATANG DI BLOG SAYA</p>
            <h1>Halo, Saya <span>Ryan Eggi Sanjaya</span></h1>
            <p>
                Selamat datang di blog pribadi saya.
                Di sini saya berbagi cerita, pengalaman,
                inspirasi, dan berbagai hal menarik.
            </p>
            <a href="#artikel" class="btn">Baca Artikel</a>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about">
        <h2>Tentang Saya</h2>
        <div class="about-content">
            <img src="img/p.jpeg" width="100" height="140"
                 alt="Foto profil">
            <div>
                <h3>Perkenalkan, Saya Ryan Eggi Sanjaya</h3>
                <p>
                    Saya adalah seseorang yang senang belajar,
                    berbagi pengalaman, dan mencoba hal-hal baru.
                    Blog ini menjadi tempat saya menyimpan cerita,
                    pemikiran, dan perjalanan hidup.
                </p>
            </div>
        </div>
    </section>

    <!-- ARTIKEL -->
    <section class="artikel" id="artikel">
        <h2>Artikel Terbaru</h2>

        <input
            type="text"
            id="search"
            placeholder="Cari artikel..."
        >

        <div class="artikel-container" id="artikelContainer">

            <div class="card">
                <img src="img/p2.jpeg" width="100" height="140"
                     alt="Menulis">
                <div class="card-content">
                    <h3>Pengalaman Pertama Saya</h3>
                    <p>
                        Cerita tentang pengalaman pertama
                        yang memberikan banyak pelajaran.
                    </p>
                    <a href="#kontak">Baca Selengkapnya</a>
                </div>
            </div>

            <div class="card">
                <img src="img/p3.jpeg" width="100" height="140"
                     alt="Inspirasi">
                <div class="card-content">
                    <h3>Motivasi Dalam Kehidupan</h3>
                    <p>
                        Belajar untuk tetap semangat
                        dan tidak mudah menyerah.
                    </p>
                    <a href="#kontak">Baca Selengkapnya</a>
                </div>
            </div>

            <div class="card">
                <img src="img/p4.jpeg" width="200" height="140"
                     alt="Menulis artikel">
                <div class="card-content">
                    <h3>Belajar Hal Baru</h3>
                    <p>
                        Setiap hari adalah kesempatan
                        untuk mendapatkan ilmu baru.
                    </p>
                    <a href="#kontak">Baca Selengkapnya</a>
                </div>
            </div>
            <div class="register-container">

        <div class="register-box">
            <h1>My<span>Blog.</span></h1>
            <h2>Buat Akun Baru</h2>
            <p>Silakan isi formulir pendaftaran berikut.</p>

            <form id="registerForm">

                <label>Nama Lengkap</label>
                <input type="text" id="nama"
                    placeholder="Masukkan nama lengkap" required>

                <label>Username</label>
                <input type="text" id="username"
                    placeholder="Buat username" required>

                <label>Email</label>
                <input type="email" id="email"
                    placeholder="Masukkan email" required>

                <label>Nomor HP</label>
                <input type="tel" id="nomor"
                    placeholder="Masukkan nomor HP" required>

                <label>Jenis Kelamin</label>
                <select id="gender" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>

                <label>Password</label>
                <input type="password" id="password"
                    placeholder="Buat password" required>

                <label>Konfirmasi Password</label>
                <input type="password" id="konfirmasi"
                    placeholder="Ulangi password" required>

                <button type="submit">DAFTAR SEKARANG</button>

            </form>

            <p id="pesan"></p>

            <div class="login-link">
                Sudah punya akun?
                <a href="login.html">Login di sini</a>
            </div>

            <a href="index.php" class="back">← Kembali ke Beranda</a>
        </div>

        </div>
    </section>

    <!-- KONTAK -->
    <section class="kontak" id="kontak">
        <h2>Hubungi Saya</h2>
        <p>Silakan kirim pesan melalui formulir berikut.</p>

        <form id="contactForm">
            <input type="text" placeholder="Nama Anda" required>
            <input type="email" placeholder="Email Anda" required>
            <textarea placeholder="Tulis pesan Anda..." required></textarea>
            <button type="submit">Kirim Pesan</button>
        </form>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>© 2622500049_Ryan Eggi Sanjaya_SI1J_UTS_Pemograman Web Dasar.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>