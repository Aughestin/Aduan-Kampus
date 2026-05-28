<?php
session_start();
require_once("config/koneksi.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=profile.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_lengkap = $nim = $prodi = $email = "";

$query = "SELECT nama_lengkap, nim, prodi, email FROM users WHERE id = ? LIMIT 1";
$stmt = $conn->prepare($query);

if (!$stmt) {
    die("SQL error: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($nama_lengkap, $nim, $prodi, $email);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor.Kan! - Informasi Akun</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<header class="navbar">
    <div class="container">
        <nav>
            <ul>
                <li><a href="index.php">BERANDA</a></li>
                <li><a href="profile.php" class="active">PROFILE</a></li>
                <li><a href="about.php">ABOUT</a></li>
            </ul>
            <ul class="right-menu">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><span class="user-greeting" style="color: #fff; margin-right: 15px; font-weight: 600;">Halo, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span></li>
                <?php endif; ?>
                <li><a href="riwayat_pengaduan.php">RIWAYAT</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="profile-page">
    <div class="top-wave-bg"></div>
    <div class="profile-container">
        <div class="profile-header">
            <i class="fas fa-user-circle profile-icon"></i>
            <h2>Informasi Akun</h2>
        </div>
        <div class="profile-info-grid">
            <div class="info-item">
                <label>Nama Lengkap :</label>
                <p id="nama_lengkap_data"><?= htmlspecialchars($nama_lengkap) ?></p>
            </div>
            <div class="info-item">
                <label>NIM :</label>
                <p id="nim_data"><?= htmlspecialchars($nim) ?></p>
            </div>
            <div class="info-item">
                <label>Prodi :</label>
                <p id="prodi_data"><?= htmlspecialchars($prodi ?: 'Belum diisi') ?></p>
            </div>
            <div class="info-item">
                <label>Email :</label>
                <p id="email_data"><?= htmlspecialchars($email) ?></p>
            </div>
            <div class="info-item">
                <label>Password :</label>
                <p id="password_data">********</p>
            </div>
        </div>
    </div>

    <button class="btn-logout" onclick="if(confirm('Yakin ingin logout?')) location.href='logout.php'">Log Out</button>
    <div class="bottom-wave-bg"></div>
</main>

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