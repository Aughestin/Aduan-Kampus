<?php
session_start();
require_once("../config/koneksi.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$sedang_diproses_count = 0;
$ditanggapi_count = 0;
$selesai_count = 0;

$sql_diproses = "SELECT COUNT(*) AS count FROM pengaduan WHERE status = 'Diajukan' OR status = 'Diproses'";
$result_diproses = $conn->query($sql_diproses);
if ($result_diproses) {
    $row = $result_diproses->fetch_assoc();
    $sedang_diproses_count = $row['count'];
}

$sql_selesai = "SELECT COUNT(*) AS count FROM pengaduan WHERE status = 'Selesai'";
$result_selesai = $conn->query($sql_selesai);
if ($result_selesai) {
    $row = $result_selesai->fetch_assoc();
    $selesai_count = $row['count'];
}

$sql_ditanggapi = "SELECT COUNT(DISTINCT p.id) AS count FROM pengaduan p 
                   INNER JOIN tanggapan t ON p.id = t.pengaduan_id WHERE p.status = 'Diproses'";
$result_ditanggapi = $conn->query($sql_ditanggapi);
if ($result_ditanggapi) {
    $row = $result_ditanggapi->fetch_assoc();
    $ditanggapi_count = $row['count'];
}

$aduan_terbaru = [];
$sql_aduan_terbaru = "SELECT deskripsi, lokasi FROM pengaduan WHERE DATE(tanggal_pengaduan) = CURDATE() ORDER BY tanggal_pengaduan DESC";
$result_aduan_terbaru = $conn->query($sql_aduan_terbaru);
if ($result_aduan_terbaru) {
    while ($row = $result_aduan_terbaru->fetch_assoc()) {
        $aduan_terbaru[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor.Kan! - Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/admin_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Lapor.Kan!</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard_admin.php" class="active"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a></li>
                    <li><a href="data_pengaduan.php"><i class="fas fa-clipboard-list"></i> <span>Data Pengaduan</span></a></li>
                    <li><a href="admin_riwayatpengaduan.php"><i class="fas fa-history"></i> <span>Riwayat Pengaduan</span></a></li>
                    <li><a href="logout_admin.php" onclick="return confirm('Yakin ingin logout?');"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
                </ul>
            </nav>
        </aside>

        <div class="main-content">
            <header class="navbar-dashboard">
                <div class="navbar-left">
                    <i class="fas fa-bars toggle-sidebar"></i>
                    <h3>Dashboard</h3>
                </div>
                <div class="navbar-right">
                    <div class="search-box">
                        <input type="text" placeholder="search here">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="user-profile">
                        <i class="fas fa-user-circle"></i>
                        <span>Admin</span>
                    </div>
                </div>
            </header>

            <main class="dashboard-main">
                <h1>SELAMAT DATANG, Lapor.Kan!</h1>

                <div class="stats-cards">
                    <div class="card sedang-diproses">
                        <span><?= $sedang_diproses_count ?></span>
                        <i class="fas fa-sync-alt"></i>
                        <p>Sedang diproses</p>
                    </div>
                    <div class="card ditanggapi">
                        <span><?= $ditanggapi_count ?></span>
                        <i class="fas fa-clipboard-check"></i>
                        <p>Pengaduan ditanggapi</p>
                    </div>
                    <div class="card selesai">
                        <span><?= $selesai_count ?></span>
                        <i class="fas fa-check-circle"></i>
                        <p>Pengaduan selesai</p>
                    </div>
                </div>

                <div class="recent-aduan">
                    <h2>Aduan Terbaru (Hari Ini)</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Deskripsi Aduan</th>
                                <th>Lokasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($aduan_terbaru) > 0): ?>
                                <?php foreach ($aduan_terbaru as $aduan): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($aduan['deskripsi']) ?></td>
                                        <td><?= htmlspecialchars($aduan['lokasi']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2" style="text-align: center;">Tidak ada aduan terbaru hari ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.querySelector('.toggle-sidebar').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
            document.querySelector('.main-content').classList.toggle('sidebar-collapsed');
        });
    </script>
</body>
</html>