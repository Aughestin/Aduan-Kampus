<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Lapor.Kan!</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="navbar">
    <div class="container">
        <nav>
            <ul>
                <li><a href="index.php">BERANDA</a></li>
                <li><a href="profil.php">PROFILE</a></li>
                <li><a href="about.php" class="active">ABOUT</a></li>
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

<section class="about-section">
    <div class="container">
        <h1>Tentang Lapor.Kan!</h1>
        <p><strong>Lapor.Kan!</strong> adalah platform aduan fasilitas kampus yang dirancang untuk menjembatani komunikasi antara mahasiswa dan pihak pengelola kampus. Melalui portal ini, mahasiswa dapat menyampaikan keluhan atau masukan mengenai berbagai fasilitas kampus yang memerlukan perhatian atau perbaikan.</p>
        <p>Dengan teknologi yang mudah diakses, kami bertujuan untuk menciptakan lingkungan kampus yang lebih baik, tertib, dan mendukung proses belajar mengajar. Setiap laporan yang masuk akan diproses secara transparan dan dapat dipantau statusnya oleh pelapor.</p>

        <h2>Visi</h2>
        <p>Mewujudkan kampus yang responsif terhadap kebutuhan mahasiswanya melalui sistem pelaporan yang efisien dan modern.</p>

        <h2>Misi</h2>
        <ul>
            <li>Menyediakan akses mudah bagi mahasiswa untuk melaporkan masalah fasilitas.</li>
            <li>Menjamin transparansi dalam proses penanganan aduan.</li>
            <li>Meningkatkan kenyamanan dan keamanan lingkungan kampus.</li>
            <li>Mendorong partisipasi aktif mahasiswa dalam menjaga fasilitas bersama.</li>
        </ul>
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