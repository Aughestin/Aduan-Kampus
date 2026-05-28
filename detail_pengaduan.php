<?php
session_start();
require_once("config/koneksi.php");

if (!isset($_GET['id'])) {
    echo "ID pengaduan tidak tersedia.";
    exit;
}

$id = intval($_GET['id']);

$query = "SELECT * FROM pengaduan WHERE id = ? LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Data pengaduan tidak ditemukan.";
    exit;
}

$data = $result->fetch_assoc();

$nama      = htmlspecialchars($data['nama_lengkap']);
$nim       = htmlspecialchars($data['nim']);
$lokasi    = htmlspecialchars($data['lokasi']);
$deskripsi = nl2br(htmlspecialchars($data['deskripsi']));
$bukti     = !empty($data['bukti']) ? $data['bukti'] : null;
$status    = $data['status'] ?? 'Diajukan';

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor.Kan! - Detail Pengaduan</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .detail-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 50px;
        }
        .detail-box {
            display: flex;
            width: 80%;
            background-color: #fbeeee;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            padding: 40px;
        }
        .left-side, .right-side {
            flex: 1;
            padding: 20px;
        }
        .left-side {
            border-right: 2px solid #e0c0c0;
            text-align: center;
        }
        .image-wrapper img {
            max-width: 100%;
            border-radius: 12px;
        }
        .right-side h3 {
            margin-bottom: 4px;
            font-weight: bold;
            border-bottom: 1px solid #333;
            padding-bottom: 2px;
            margin-top: 20px;
        }
        .right-side p {
            margin: 8px 0;
            padding: 10px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
        }
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85em;
            margin-top: 15px;
            text-transform: uppercase;
        }
        .status-diajukan { background-color: #ffeaa7; color: #b7791f; }
        .status-diproses { background-color: #74b9ff; color: #0984e3; }
        .status-selesai  { background-color: #55efc4; color: #00b894; }
    </style>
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
                <li><a href="riwayat_pengaduan.php" class="active">RIWAYAT</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="detail-page">
    <div class="detail-wrapper">
        <div class="detail-box">
            <div class="left-side">
                <h3>Bukti Pengaduan</h3>
                <div class="image-wrapper">
                    <?php if ($bukti && file_exists($bukti)): ?>
                        <img src="<?= $bukti ?>" alt="Bukti Pengaduan">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/250x150?text=Tidak+Ada+Bukti" alt="Tidak Ada Bukti">
                    <?php endif; ?>
                </div>
                <div class="status-container">
                    <span class="status-badge status-<?= strtolower($status) ?>"><?= $status ?></span>
                </div>
            </div>
            <div class="right-side">
                <h3>Nama Lengkap</h3>
                <p><?= $nama ?></p>
                <h3>NIM</h3>
                <p><?= $nim ?></p>
                <h3>Lokasi</h3>
                <p><?= $lokasi ?></p>
                <h3>Deskripsi</h3>
                <p><?= $deskripsi ?></p>
            </div>
        </div>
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