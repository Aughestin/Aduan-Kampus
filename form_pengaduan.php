<?php
session_start();
require_once("config/koneksi.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=form_pengaduan.php");
    exit;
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

        $file_tmp    = $_FILES['bukti']['tmp_name'];
        $file_name   = basename($_FILES['bukti']['name']);
        $file_ext    = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_filename = uniqid() . "." . $file_ext;
        $target_path = $upload_dir . $new_filename;

        if (move_uploaded_file($file_tmp, $target_path)) {
            $bukti_path = $target_path;
        }
    }

    $query = "INSERT INTO pengaduan (nama_lengkap, nim, lokasi, deskripsi, bukti, user_id, status) VALUES (?, ?, ?, ?, ?, ?, 'Diajukan')";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssi", $nama_lengkap, $nim, $lokasi, $deskripsi, $bukti_path, $user_id);

    if ($stmt->execute()) {
        $last_id = $conn->insert_id;

        $initial_status = 'Diajukan';
        $initial_catatan = 'Pengaduan baru diajukan oleh pengguna.';
        $admin_id_default = 1;

        $stmt_riwayat = $conn->prepare("INSERT INTO riwayat_pengaduan (pengaduan_id, admin_id, status, catatan) VALUES (?, ?, ?, ?)");
        $stmt_riwayat->bind_param("iiss", $last_id, $admin_id_default, $initial_status, $initial_catatan);
        $stmt_riwayat->execute();
        $stmt_riwayat->close();

        header("Location: detail_pengaduan.php?id=" . $last_id);
        exit;
    } else {
        echo "<script>alert('Gagal mengirim pengaduan.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor.Kan! - Formulir Pengaduan</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<header class="navbar">
    <div class="container">
        <nav>
            <ul>
                <li><a href="index.php">BERANDA</a></li>
                <li><a href="profil.php">PROFILE</a></li>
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

<main class="complaint-form-page">
    <div class="complaint-form-container">
        <div class="form-title-bar">
            <h3>Formulir Pengaduan</h3>
        </div>
        <form action="" method="POST" enctype="multipart/form-data" class="complaint-form">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap :</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="nim">NIM :</label>
                <input type="text" id="nim" name="nim" required>
            </div>
            <div class="form-group">
                <label for="lokasi">Lokasi :</label>
                <select id="lokasi" name="lokasi" class="select2" required>
                    <option value="" disabled selected>Pilih Lokasi</option>
                    <optgroup label="Fakultas Hukum dan Bisnis">
                        <option value="Fakultas Hukum dan Bisnis - Ruang 1">Ruang 1</option>
                        <option value="Fakultas Hukum dan Bisnis - Ruang 2">Ruang 2</option>
                        <option value="Fakultas Hukum dan Bisnis - Ruang 3">Ruang 3</option>
                        <option value="Fakultas Hukum dan Bisnis - Ruang 4">Ruang 4</option>
                        <option value="Fakultas Hukum dan Bisnis - Ruang 5">Ruang 5</option>
                    </optgroup>
                    <optgroup label="Fakultas Ilmu Kesehatan">
                        <option value="Fakultas Ilmu Kesehatan - Ruang 1">Ruang 1</option>
                        <option value="Fakultas Ilmu Kesehatan - Ruang 2">Ruang 2</option>
                        <option value="Fakultas Ilmu Kesehatan - Ruang 3">Ruang 3</option>
                        <option value="Fakultas Ilmu Kesehatan - Ruang 4">Ruang 4</option>
                        <option value="Fakultas Ilmu Kesehatan - Ruang 5">Ruang 5</option>
                    </optgroup>
                    <optgroup label="Fakultas Ilmu Komputer">
                        <option value="Fakultas Ilmu Komputer - Ruang 1">Ruang 1</option>
                        <option value="Fakultas Ilmu Komputer - Ruang 2">Ruang 2</option>
                        <option value="Fakultas Ilmu Komputer - Ruang 3">Ruang 3</option>
                        <option value="Fakultas Ilmu Komputer - Ruang 4">Ruang 4</option>
                        <option value="Fakultas Ilmu Komputer - Ruang 5">Ruang 5</option>
                    </optgroup>
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi">Keluhan :</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required></textarea>
            </div>
            <div class="form-group">
                <label for="bukti">Bukti :</label>
                <input type="file" id="bukti" name="bukti" accept="image/*" class="file-input">
                <div class="custom-file-input">
                    <i class="fas fa-folder"></i> Upload Bukti
                </div>
            </div>
            <button type="submit" class="btn-kirim">Kirim</button>
        </form>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.querySelector('.custom-file-input').addEventListener('click', function() {
        document.getElementById('bukti').click();
    });

    document.getElementById('bukti').addEventListener('change', function() {
        const fileName = this.files[0] ? this.files[0].name : 'Pilih File';
        document.querySelector('.custom-file-input').innerHTML = '<i class="fas fa-file"></i> ' + fileName;
    });

    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Cari Lokasi",
            width: '100%'
        });
    });
</script>
</body>
</html>