<?php
session_start();
require_once("../config/koneksi.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pengaduan_id = intval($_POST['id']);
    $new_status   = $_POST['status'];

    $allowed_statuses = ['Diajukan', 'Diproses', 'Selesai'];
    if (!in_array($new_status, $allowed_statuses)) {
        $_SESSION['pesan_error'] = "Status tidak valid.";
        header("Location: data_pengaduan.php");
        exit;
    }

    $admin_id_riwayat = isset($_SESSION['admin_id']) ? intval($_SESSION['admin_id']) : 1; 

    $stmt_pengaduan = $conn->prepare("UPDATE pengaduan SET status = ? WHERE id = ?");
    $stmt_pengaduan->bind_param("si", $new_status, $pengaduan_id);

    if ($stmt_pengaduan->execute()) {
        $catatan_riwayat = "Status pengaduan diubah menjadi '" . htmlspecialchars($new_status) . "'";
        
        if ($new_status === 'Selesai') {
            $catatan_riwayat .= " (Pengaduan telah selesai ditangani)";
        } elseif ($new_status === 'Diproses') {
             $catatan_riwayat .= " (Sedang dalam proses penanganan oleh admin)";
        } elseif ($new_status === 'Diajukan') {
             $catatan_riwayat .= " (Kembali diajukan/diatur ulang)";
        }
        
        $stmt_riwayat = $conn->prepare("INSERT INTO riwayat_pengaduan (pengaduan_id, admin_id, status, catatan, tanggal) VALUES (?, ?, ?, ?, NOW())");
        $stmt_riwayat->bind_param("iiss", $pengaduan_id, $admin_id_riwayat, $new_status, $catatan_riwayat);
       
        if ($stmt_riwayat->execute()) {
            $_SESSION['pesan_sukses'] = "Status pengaduan berhasil diperbarui dan riwayat tercatat.";
        } else {
            error_log("Error inserting into riwayat_pengaduan: " . $stmt_riwayat->error);
            $_SESSION['pesan_error'] = "Status pengaduan berhasil diperbarui, tetapi GAGAL mencatat ke riwayat.";
        }
        $stmt_riwayat->close();
    } else {
        $_SESSION['pesan_error'] = "Gagal memperbarui status pengaduan: " . $stmt_pengaduan->error;
    }
    $stmt_pengaduan->close();

    header("Location: data_pengaduan.php");
    exit;
} else {
    $_SESSION['pesan_error'] = "Permintaan tidak valid untuk memperbarui status.";
    header("Location: data_pengaduan.php");
    exit;
}
?>