<?php
session_start();
require_once("config/koneksi.php");

$last_id = null;

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $nim          = trim($_POST['nim']);
    $lokasi       = trim($_POST['lokasi']);
    $deskripsi    = trim($_POST['deskripsi']);
    $user_id      = $_SESSION['user_id'];

    $bukti_path = null;

    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_tmp     = $_FILES['bukti']['tmp_name'];
        $file_name    = basename($_FILES['bukti']['name']);
        $file_ext     = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_filename = uniqid() . "." . $file_ext;
        $target_path  = $upload_dir . $new_filename;

        if (move_uploaded_file($file_tmp, $target_path)) {
            $bukti_path = $target_path;
        } else {
            error_log("Gagal mengunggah file bukti untuk user_id: " . $user_id);
            $_SESSION['upload_error'] = "Terjadi kesalahan saat mengunggah bukti.";
        }
    }

    $query = "INSERT INTO pengaduan (nama_lengkap, nim, lokasi, deskripsi, bukti, user_id) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssi", $nama_lengkap, $nim, $lokasi, $deskripsi, $bukti_path, $user_id);

    if ($stmt->execute()) {
        $last_id = $conn->insert_id;

        $initial_status = 'Diajukan';
        $initial_catatan = 'Pengaduan baru Diajukan oleh pengguna.';
        $admin_id_default = 1;

        $query_riwayat = "INSERT INTO riwayat_pengaduan (pengaduan_id, admin_id, status, catatan, tanggal) VALUES (?, ?, ?, ?, NOW())";
        $stmt_riwayat = $conn->prepare($query_riwayat);
        $stmt_riwayat->bind_param("iiss", $last_id, $admin_id_default, $initial_status, $initial_catatan);
        
        if (!$stmt_riwayat->execute()) {
            error_log("Gagal mencatat pengajuan awal ke riwayat_pengaduan: " . $stmt_riwayat->error);
        }
        $stmt_riwayat->close();

        header("Location: riwayat_pengaduan.php?status=success&id=" . $last_id);
        exit();
    } else {
        error_log("Gagal menyimpan pengaduan ke database: " . $stmt->error);
        $_SESSION['form_error'] = "Terjadi kesalahan saat menyimpan pengaduan: " . $stmt->error;
        header("Location: form_pengaduan.php");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: form_pengaduan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor.Kan! - Laporan Terkirim!</title>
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
                <li><a href="profile.php">PROFILE</a></li>
                <li><a href="about.php">ABOUT</a></li>
            </ul>
            <ul class="right-menu">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><span class="user-greeting" style="color: #fff; margin-right: 15px; font-weight: 600;">Halo, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span></li>
                <?php endif; ?>
                <li><a href="riwayat_pengaduan.php">RIWAYAT</a></li>
                <li><a href="logout.php" onclick="return confirm('Yakin ingin logout?');">LOGOUT</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="success-page">
    <div class="success-container">
        <h1>Laporan Terkirim!</h1>
        <p class="success-message">Terima kasih atas partisipasi Anda. Laporan Anda telah berhasil dikirim dan sedang dalam proses verifikasi oleh petugas kampus.</p>
        <div class="check-icon-circle">
            <i class="fas fa-check"></i>
        </div>
        <?php if ($last_id): ?>
            <a href="riwayat_pengaduan.php" class="btn-lihat-laporan">Lihat Riwayat Laporan</a>
        <?php else: ?>
            <p>Terjadi kesalahan, laporan mungkin tidak tersimpan dengan benar.</p>
        <?php endif; ?>
    </div>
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