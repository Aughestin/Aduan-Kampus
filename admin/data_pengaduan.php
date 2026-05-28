<?php
session_start();
require_once("../config/koneksi.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = "SELECT
            p.id AS pengaduan_id,
            p.nama_lengkap AS nama_pelapor,
            p.nim,
            p.lokasi,
            p.deskripsi AS deskripsi_pengaduan,
            p.bukti,
            p.status,
            p.tanggal_pengaduan,
            DATE_FORMAT(p.tanggal_pengaduan, '%d-%m-%Y') AS tanggal_formatted,
            t.isi_tanggapan
          FROM pengaduan p
          LEFT JOIN (
              SELECT
                  pengaduan_id,
                  isi_tanggapan,
                  ROW_NUMBER() OVER (PARTITION BY pengaduan_id ORDER BY tanggal_tanggapan DESC) as rn
              FROM tanggapan
          ) t ON p.id = t.pengaduan_id AND t.rn = 1
          WHERE p.status != 'Selesai'
          ORDER BY p.tanggal_pengaduan DESC";

$result = $conn->query($query);
$pengaduan_data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pengaduan_data[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor.Kan! - Data Pengaduan Admin</title>
    <link rel="stylesheet" href="../assets/css/admin_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .status-control-area {
            margin-top: 5px;
            position: relative;
        }
        .status-options-hidden {
            flex-direction: column;
            gap: 5px;
            padding: 5px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
            position: absolute;
            z-index: 10;
            left: 0;
            top: 100%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            min-width: 200px;
        }
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .tanggapan-popup {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 500px;
            position: relative;
            animation: fadeIn 0.3s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .close-popup {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            font-size: 1.5em;
            cursor: pointer;
            color: #888;
            transition: color 0.2s ease;
        }
        .close-popup:hover { color: #333; }
        .tanggapan-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 100%;
        }
        .tanggapan-form textarea {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9em;
            background-color: white;
            width: 100%;
            box-sizing: border-box;
            resize: vertical;
            min-height: 120px;
        }
        .btn-action {
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }
        .btn-action.toggle-status-options { background-color: #007bff; }
        .btn-action.toggle-status-options:hover { background-color: #0056b3; }
        .btn-action.update-status-btn {
            background-color: #28a745;
            width: 100%;
            box-sizing: border-box;
        }
        .btn-action.update-status-btn:hover { background-color: #218838; }
        .btn-action.toggle-tanggapan { background-color: #5bc0de; }
        .btn-action.toggle-tanggapan:hover { background-color: #31b0d5; }
        .btn-action.kirim-tanggapan-btn {
            background-color: #0d6efd;
            width: 100%;
            box-sizing: border-box;
            padding: 10px 15px;
            font-size: 1em;
        }
        .btn-action.kirim-tanggapan-btn:hover { background-color: #0a58ca; }
        .action-buttons a.btn-action {
            display: block;
            margin-bottom: 5px;
            padding: 8px 12px;
            border-radius: 4px;
            text-align: center;
            text-decoration: none;
            color: white;
            font-size: 0.9em;
        }
        .success-message, .error-message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
                    <li><a href="data_pengaduan.php" class="active"><i class="fas fa-clipboard-list"></i> <span>Data Pengaduan</span></a></li>
                    <li><a href="admin_riwayatpengaduan.php"><i class="fas fa-history"></i> <span>Riwayat Pengaduan</span></a></li>
                    <li><a href="logout_admin.php" onclick="return confirm('Yakin ingin logout?');"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
                </ul>
            </nav>
        </aside>

        <div class="main-content">
            <header class="navbar-dashboard">
                <div class="navbar-left">
                    <i class="fas fa-bars toggle-sidebar"></i>
                    <h3>Data Pengaduan</h3>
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
                <h1>Data Pengaduan Mahasiswa</h1>
                <p class="table-subtitle">Table</p>

                <?php if (isset($_SESSION['pesan_sukses'])): ?>
                    <div class="success-message"><?php echo htmlspecialchars($_SESSION['pesan_sukses']); ?></div>
                    <?php unset($_SESSION['pesan_sukses']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['pesan_error'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($_SESSION['pesan_error']); ?></div>
                    <?php unset($_SESSION['pesan_error']); ?>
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
                            <?php if (!empty($pengaduan_data)): ?>
                                <?php foreach ($pengaduan_data as $aduan): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($aduan['tanggal_formatted']); ?></td>
                                        <td><?php echo htmlspecialchars($aduan['nama_pelapor']); ?></td>
                                        <td><?php echo htmlspecialchars($aduan['nim']); ?></td>
                                        <td><?php echo htmlspecialchars($aduan['lokasi']); ?></td>
                                        <td><?php echo htmlspecialchars($aduan['deskripsi_pengaduan']); ?></td>
                                        <td>
                                            <?php if (!empty($aduan['bukti'])): ?>
                                                <a href="../<?php echo htmlspecialchars($aduan['bukti']); ?>" target="_blank">Lihat Bukti</a>
                                            <?php else: ?>
                                                Tidak Ada
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            echo htmlspecialchars($aduan['status']); 
                                            if (!empty($aduan['isi_tanggapan'])) {
                                                echo "<br><small>(" . htmlspecialchars($aduan['isi_tanggapan']) . ")</small>";
                                            }
                                            ?>
                                        </td>
                                        <td class="action-buttons">
                                            <div class="status-control-area">
                                                <button type="button" class="btn-action toggle-status-options">Ubah Status</button>
                                                <div class="status-options-hidden" style="display: none;">
                                                    <form action="update_status.php" method="POST" class="status-update-form">
                                                        <input type="hidden" name="id" value="<?php echo $aduan['pengaduan_id']; ?>">
                                                        <select name="status" class="status-select">
                                                            <option value="Diajukan" <?php echo ($aduan['status'] == 'Diajukan') ? 'selected' : ''; ?>>Diajukan</option>
                                                            <option value="Diproses" <?php echo ($aduan['status'] == 'Diproses') ? 'selected' : ''; ?>>Sedang Diproses</option>
                                                            <option value="Selesai" <?php echo ($aduan['status'] == 'Selesai') ? 'selected' : ''; ?>>Pengaduan Selesai</option>
                                                        </select>
                                                        <button type="submit" class="btn-action update-status-btn">Simpan</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <button type="button" class="btn-action toggle-tanggapan" data-id="<?php echo $aduan['pengaduan_id']; ?>">Tanggapi Pengaduan</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center;">Tidak ada data pengaduan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="footer-notes">
                    <p>Catatan : Data laporan diperbarui setiap 24 Jam. Jika laporan tidak muncul silakan hubungi admin kampus!</p>
                    <p>© 2026 Lapor.Kan! Sistem Pengaduan Mahasiswa | Versi 1.0</p>
                </div>
            </main>
        </div>
    </div>

    <div id="tanggapanModal" class="modal-overlay">
        <div class="tanggapan-popup">
            <button class="close-popup">&times;</button>
            <h2>Tanggapi Pengaduan</h2>
            <form action="kirim_tanggapan.php" method="POST" class="tanggapan-form">
                <input type="hidden" name="pengaduan_id" id="modalPengaduanId">
                <textarea name="isi_tanggapan" placeholder="Isi tanggapan Anda..." required></textarea>
                <button type="submit" class="btn-action kirim-tanggapan-btn">Kirim Tanggapan</button>
            </form>
        </div>
    </div>

    <script>
        document.querySelector('.toggle-sidebar').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
            document.querySelector('.main-content').classList.toggle('sidebar-collapsed');
        });

        function closeAllPopups() {
            document.querySelectorAll('.status-options-hidden').forEach(div => {
                div.style.display = 'none';
            });
            document.getElementById('tanggapanModal').style.display = 'none';
        }

        document.querySelectorAll('.toggle-status-options').forEach(button => {
            button.addEventListener('click', function(event) {
                event.stopPropagation();
                closeAllPopups();
                const optionsDiv = this.nextElementSibling;
                if (optionsDiv && optionsDiv.classList.contains('status-options-hidden')) {
                    optionsDiv.style.display = (optionsDiv.style.display === 'none' || optionsDiv.style.display === '') ? 'flex' : 'none';
                }
            });
        });

        document.querySelectorAll('.toggle-tanggapan').forEach(button => {
            button.addEventListener('click', function(event) {
                event.stopPropagation();
                closeAllPopups();
                const pengaduanId = this.dataset.id;
                document.getElementById('modalPengaduanId').value = pengaduanId;
                document.getElementById('tanggapanModal').style.display = 'flex';
            });
        });

        document.querySelector('.close-popup').addEventListener('click', function() {
            document.getElementById('tanggapanModal').style.display = 'none';
        });

        document.getElementById('tanggapanModal').addEventListener('click', function(event) {
            if (event.target === this) {
                this.style.display = 'none';
            }
        });

        document.querySelectorAll('.status-options-hidden').forEach(div => {
            div.addEventListener('click', function(event) {
                event.stopPropagation();
            });
        });
    </script>
</body>
</html>