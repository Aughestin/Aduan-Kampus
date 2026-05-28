<?php
session_start();
require_once("config/koneksi.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$pengaduan_data = [];

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$query = "
    SELECT
        p.id AS pengaduan_id,
        p.nama_lengkap AS nama_pelapor,
        p.nim,
        p.lokasi,
        p.deskripsi AS deskripsi_pengaduan,
        p.bukti,
        p.status AS current_status,
        DATE_FORMAT(p.tanggal_pengaduan, '%d-%m-%Y %H:%i') AS tanggal_pengaduan_formatted,
        rp.status AS riwayat_status,
        rp.catatan AS riwayat_catatan,
        DATE_FORMAT(rp.tanggal, '%d-%m-%Y %H:%i') AS riwayat_tanggal_formatted,
        t.isi_tanggapan,
        DATE_FORMAT(t.tanggal_tanggapan, '%d-%m-%Y %H:%i') AS tanggal_tanggapan_formatted
    FROM pengaduan p
    LEFT JOIN riwayat_pengaduan rp ON p.id = rp.pengaduan_id
    LEFT JOIN (
        SELECT
            pengaduan_id,
            isi_tanggapan,
            tanggal_tanggapan,
            ROW_NUMBER() OVER (PARTITION BY pengaduan_id ORDER BY tanggal_tanggapan DESC) as rn
        FROM tanggapan
    ) t ON p.id = t.pengaduan_id AND t.rn = 1
    WHERE p.user_id = ?
    ORDER BY p.tanggal_pengaduan DESC, rp.tanggal ASC;
";

$stmt = $conn->prepare($query);
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$grouped_pengaduan = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pengaduan_id = $row['pengaduan_id'];
        
        if (!isset($grouped_pengaduan[$pengaduan_id])) {
            $grouped_pengaduan[$pengaduan_id] = [
                'id' => $row['pengaduan_id'],
                'nama_pelapor' => $row['nama_pelapor'],
                'nim' => $row['nim'],
                'lokasi' => $row['lokasi'],
                'deskripsi_pengaduan' => $row['deskripsi_pengaduan'],
                'bukti' => $row['bukti'],
                'current_status' => $row['current_status'],
                'tanggal_pengaduan_formatted' => $row['tanggal_pengaduan_formatted'],
                'isi_tanggapan' => $row['isi_tanggapan'],
                'tanggal_tanggapan_formatted' => $row['tanggal_tanggapan_formatted'],
                'riwayat_status_changes' => []
            ];
        }

        if (!empty($row['riwayat_status'])) {
            $grouped_pengaduan[$pengaduan_id]['riwayat_status_changes'][] = [
                'status' => $row['riwayat_status'],
                'catatan' => $row['riwayat_catatan'],
                'tanggal' => $row['riwayat_tanggal_formatted']
            ];
        }
    }
    $pengaduan_data = array_values($grouped_pengaduan);
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RIWAYAT PENGADUAN - Lapor.Kan!</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .complaint-table th,
        .complaint-table td {
            padding: 10px 15px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }
        .complaint-table th {
            background-color: #f2f2f2;
            font-weight: 600;
            color: #333;
            text-transform: uppercase;
        }
        td[data-status="DIAJUKAN"] { color: #007bff; font-weight: bold; }
        td[data-status="DIPROSES"] { color: #ffc107; font-weight: bold; }
        td[data-status="SELESAI"]  { color: #28a745; font-weight: bold; }
        td[data-status="DITOLAK"]   { color: #dc3545; font-weight: bold; }

        .complaint-table td:nth-child(4) {
            max-width: 250px;
            white-space: normal;
            word-wrap: break-word;
        }
        .complaint-table td:nth-child(5) {
            max-width: 300px;
            white-space: normal;
            word-wrap: break-word;
        }
        .complaint-table td .status-history {
            font-size: 0.85em;
            color: #666;
            margin-top: 5px;
            padding-left: 10px;
            border-left: 2px solid #eee;
        }
        .complaint-table td .status-history div {
            margin-bottom: 5px;
        }
        .complaint-table td .status-history strong {
            display: block;
        }
    </style>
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
                <li><a href="riwayat_pengaduan.php" class="active">RIWAYAT</a></li>
                <li><a href="logout.php" onclick="return confirm('Yakin ingin logout?');">LOGOUT</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="history-page">
    <div class="history-container">
        <h1 class="page-title">RIWAYAT PENGADUAN</h1>
        <div class="table-responsive">
            <table class="complaint-table">
                <thead>
                    <tr>
                        <th>TANGGAL PENGAJUAN</th>
                        <th>NAMA</th>
                        <th>NIM</th>
                        <th>LOKASI</th>
                        <th>DESKRIPSI</th>
                        <th>BUKTI</th>
                        <th>STATUS TERKINI</th>
                        <th>HISTORI STATUS</th>
                        <th>TANGGAPAN ADMIN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pengaduan_data)): ?>
                        <?php foreach ($pengaduan_data as $aduan): ?>
                            <tr>
                                <td><?= htmlspecialchars($aduan['tanggal_pengaduan_formatted']) ?></td>
                                <td><?= htmlspecialchars($aduan['nama_pelapor']) ?></td>
                                <td><?= htmlspecialchars($aduan['nim']) ?></td>
                                <td><?= htmlspecialchars($aduan['lokasi']) ?></td>
                                <td><?= htmlspecialchars($aduan['deskripsi_pengaduan']) ?></td>
                                <td>
                                    <?php if (!empty($aduan['bukti']) && file_exists($aduan['bukti'])): ?>
                                        <a href="<?= htmlspecialchars($aduan['bukti']) ?>" target="_blank">Foto Bukti</a>
                                    <?php else: ?>
                                        Tidak Ada
                                    <?php endif; ?>
                                </td>
                                <td data-status="<?= htmlspecialchars(strtoupper($aduan['current_status'])) ?>">
                                    <?= htmlspecialchars($aduan['current_status']) ?>
                                </td>
                                <td>
                                    <div class="status-history">
                                    <?php if (!empty($aduan['riwayat_status_changes'])): ?>
                                        <?php foreach ($aduan['riwayat_status_changes'] as $riwayat): ?>
                                            <div>
                                                <strong><?= htmlspecialchars($riwayat['status']) ?></strong> pada <small><?= htmlspecialchars($riwayat['tanggal']) ?></small>
                                                <?php if (!empty($riwayat['catatan'])): ?>
                                                    <br><small><i>(<?= htmlspecialchars($riwayat['catatan']) ?>)</i></small>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        Belum ada perubahan status tercatat.
                                    <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($aduan['isi_tanggapan'])): ?>
                                        <strong><?= htmlspecialchars($aduan['isi_tanggapan']) ?></strong><br>
                                        <small>(<?= htmlspecialchars($aduan['tanggal_tanggapan_formatted']) ?>)</small>
                                    <?php else: ?>
                                        <i>Belum ada tanggapan.</i>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 20px;">Belum ada pengaduan yang Anda buat.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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