<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor.Kan! - Portal Aduan Fasilitas Kampus</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="navbar">
    <div class="container">
        <nav>
            <ul>
                <li><a href="index.php" class="active">BERANDA</a></li>
                <li><a href="profil.php">PROFILE</a></li>
                <li><a href="about.php">ABOUT</a></li>
            </ul>
            <ul class="auth-buttons">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><span class="user-greeting" style="color: #fff; margin-right: 15px; font-weight: 600;">Halo, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span></li>
                    <li><a href="logout.php" class="btn-login" style="background-color: #e74c3c;">LOGOUT</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn-login">LOGIN</a></li>
                    <li><a href="register.php" class="btn-register">REGISTER</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1>Lapor.Kan!</h1>
        <p>Selamat datang di Lapor.Kan!</p>
        <p>Platform aduan inovasi fasilitas kampus.</p>
        <p>Sampaikan keluhanmu, dan bantu kami menciptakan lingkungan kampus yang lebih nyaman dan tertata.</p>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="form_pengaduan.php" class="btn-lapor">Buat Laporan Disini</a>
        <?php else: ?>
            <a href="login.php?redirect=form_pengaduan.php" class="btn-lapor" onclick="alert('Silakan login terlebih dahulu untuk membuat laporan.');">Buat Laporan Disini</a>
        <?php endif; ?>
    </div>
</section>

<section class="benefits-section">
    <div class="container">
        <h2>Manfaat Portal Aduan Fasilitas Kampus</h2>
        <div class="benefits-grid">
            <div class="benefit-item">
                <h3>Akses Mudah & Cepat</h3>
                <p>Mahasiswa dapat langsung menyampaikan keluhan terkait fasilitas kampus hanya dengan beberapa klik tanpa harus datang ke biro administrasi.</p>
            </div>
            <div class="benefit-item">
                <h3>Suara Mahasiswa Didengar</h3>
                <p>Setiap laporan yang masuk akan menjadi perhatian pihak kampus. Ini menjadi wadah bagi mahasiswa untuk menyuarakan kondisi lingkungan kampus yang perlu diperbaiki.</p>
            </div>
            <div class="benefit-item">
                <h3>Pantau Aduan</h3>
                <p>Mahasiswa bisa memantau sejauh mana aduan mereka diproses—dari diterima, dalam penanganan, hingga selesai.</p>
            </div>
            <div class="benefit-item">
                <h3>Meningkatkan Kenyamanan Belajar</h3>
                <p>Dengan adanya pelaporan cepat dan tindak lanjut yang terpusat, mahasiswa dapat belajar dengan lebih nyaman tanpa terganggu oleh fasilitas yang rusak.</p>
            </div>
            <div class="benefit-item">
                <h3>Membangun Budaya Peduli Kampus</h3>
                <p>Portal ini mendorong mahasiswa untuk aktif menjaga lingkungan kampus bersama-sama, menciptakan ruang belajar yang aman dan layak.</p>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container footer-content">
        <div class="footer-info">
            <h3>Hubungi Kami - Portal Aduan Fasilitas Kampus</h3>
            <p>Kementerian Komunikasi dan Digital</p>
            <p>Jl. Akses Kampus, Menara Demokrasi, Lantai 11</p>
            <p>Jl. Merdeka Selatan No. 14, RT 11/RW 2, Gambir, Jakarta Pusat, 10110</p>
            <p>Email: laporkan@emailkampusmu.go.id</p>
        </div>
        <div class="footer-quote">
            <p>Kami siap membantu Anda dalam menciptakan lingkungan kampus yang lebih nyaman dan tertata melalui platform laporan yang mudah dan responsif.</p>
        </div>
    </div>
</footer>

</body>
</html>