<?php
session_start();
require_once("../config/koneksi.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $pengaduan_id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM pengaduan WHERE id = ? AND status = 'Selesai'");
    $stmt->bind_param("i", $pengaduan_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Pengaduan berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus pengaduan: " . $conn->error;
    }
    $stmt->close();
    header("Location: admin_riwayatpengaduan.php");
    exit;
}

$riwayat_pengaduan = [];
$sql_admin_riwayat = "SELECT id AS pengaduan_id, nama_lengkap, nim, lokasi, deskripsi, bukti, status, tanggal_pengaduan 
                      FROM pengaduan WHERE status = 'Selesai' ORDER BY tanggal_pengaduan DESC";

$result_admin_riwayat = $conn->query($sql_admin_riwayat);

if ($result_admin_riwayat && $result_admin_riwayat->num_rows > 0) {
    while ($row = $result_admin_riwayat->fetch_assoc()) {
        $riwayat_pengaduan[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor.Kan! - Riwayat Pengaduan Admin</title>
    <link rel="stylesheet" href="../assets/css/admin_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .action-buttons .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9em;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.2s ease;
        }
        .action-buttons .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Lapor.Kan!</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard_admin.php"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a></li>
                    <li><a href="data_pengaduan.php"><i class="fas fa-clipboard-list"></i> <span>Data Pengaduan</span></a></li>
                    <li><a href="admin_riwayatpengaduan.php" class="active"><i class="fas fa-history"></i> <span>Riwayat Pengaduan</span></a></li>
                    <li><a href="logout_admin.php" onclick="return confirm('Yakin ingin logout?');"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
                </ul>
            </nav>
        </aside>

        <div class="main-content">
            <header class="navbar-dashboard">
                <div class="navbar-left">
                    <i class="fas fa-bars toggle-sidebar"></i>
                    <h3>Riwayat Pengaduan</h3>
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
                <h1>Riwayat Pengaduan Mahasiswa</h1>

                <?php if (isset($_SESSION['message'])): ?>
                    <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px; font-weight: 600;">
                        <?= htmlspecialchars($_SESSION['message']) ?>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px; font-weight: 600;">
                        <?= htmlspecialchars($_SESSION['error']) ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <div class="data-table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Pelapor</th>
                                <th>NIM</th>
                                <th>Lokasi</th>
                                <th>Deskripsi</th>
                                <th>Bukti</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($riwayat_pengaduan)): ?>
                                <?php foreach ($riwayat_pengaduan as $aduan): ?>
                                    <tr>
                                        <td><?= date('d-m-Y', strtotime($aduan['tanggal_pengaduan'])) ?></td>
                                        <td><?= htmlspecialchars($aduan['nama_lengkap']) ?></td>
                                        <td><?= htmlspecialchars($aduan['nim']) ?></td>
                                        <td><?= htmlspecialchars($aduan['lokasi']) ?></td>
                                        <td><?= htmlspecialchars($aduan['deskripsi']) ?></td>
                                        <td>
                                            <?php if (!empty($aduan['bukti'])): ?>
                                                <a href="../<?= htmlspecialchars($aduan['bukti']) ?>" target="_blank">Lihat Bukti</a>
                                            <?php else: ?>
                                                Tidak Ada
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($aduan['status']) ?>
                                            <i class="fas fa-check-circle" style="color: green;"></i>
                                        </td>
                                        <td class="action-buttons">
                                            <a href="?action=delete&id=<?= $aduan['pengaduan_id'] ?>"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini? Tindakan ini tidak dapat dibatalkan.');"
                                               class="delete-btn">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center;">Tidak ada pengaduan dengan status 'Selesai'.</td>
                                endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="footer-notes">
                    <p>Catatan: Riwayat laporan ini hanya mencakup pengaduan yang telah diselesaikan.</p>
                    <p>© 2026 Lapor.Kan! Sistem Pengaduan Mahasiswa | Versi 1.0</p>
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