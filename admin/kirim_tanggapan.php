<?php
session_start();
require_once("../config/koneksi.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['pengaduan_id'], $_POST['isi_tanggapan'])) {
    $pengaduan_id  = intval($_POST['pengaduan_id']);
    $isi_tanggapan = trim($_POST['isi_tanggapan']);

    if (empty($isi_tanggapan)) {
        $_SESSION['pesan_error'] = "Isi tanggapan tidak boleh kosong.";
        header("Location: data_pengaduan.php");
        exit;
    }

    $admin_id = isset($_SESSION['admin_id']) ? intval($_SESSION['admin_id']) : 1;

    $sql_insert_tanggapan = "INSERT INTO tanggapan (pengaduan_id, admin_id, isi_tanggapan, tanggal_tanggapan) VALUES (?, ?, ?, NOW())";
    $stmt_insert_tanggapan = $conn->prepare($sql_insert_tanggapan);

    if (!$stmt_insert_tanggapan) {
        die("SQL Error INSERT TANGGAPAN: " . $conn->error);
    }

    $stmt_insert_tanggapan->bind_param("iis", $pengaduan_id, $admin_id, $isi_tanggapan);

    if ($stmt_insert_tanggapan->execute()) {
        $sql_update_status = "UPDATE pengaduan SET status = 'Diproses' WHERE id = ? AND status != 'Selesai'";
        $stmt_update_status = $conn->prepare($sql_update_status);

        if (!$stmt_update_status) {
            die("SQL Error UPDATE STATUS: " . $conn->error);
        }

        $stmt_update_status->bind_param("i", $pengaduan_id);
        $stmt_update_status->execute();
        $stmt_update_status->close();

        $current_status_from_db = "Diproses";
        $sql_get_status = "SELECT status FROM pengaduan WHERE id = ? LIMIT 1";
        $stmt_get_status = $conn->prepare($sql_get_status);

        if (!$stmt_get_status) {
            die("SQL Error GET STATUS: " . $conn->error);
        }

        $stmt_get_status->bind_param("i", $pengaduan_id);
        $stmt_get_status->execute();
        $res_get_status = $stmt_get_status->get_result();

        if ($res_get_status->num_rows > 0) {
            $row_status = $res_get_status->fetch_assoc();
            $current_status_from_db = $row_status['status'];
        }
        $stmt_get_status->close();

        $catatan_riwayat = "Tanggapan diberikan admin. Status: " . $current_status_from_db . ". Isi: " . substr($isi_tanggapan, 0, 100);
        $sql_riwayat = "INSERT INTO riwayat_pengaduan (pengaduan_id, admin_id, status, catatan, tanggal) VALUES (?, ?, ?, ?, NOW())";
        $stmt_riwayat = $conn->prepare($sql_riwayat);

        if (!$stmt_riwayat) {
            die("SQL Error RIWAYAT: " . $conn->error);
        }

        $stmt_riwayat->bind_param("iiss", $pengaduan_id, $admin_id, $current_status_from_db, $catatan_riwayat);

        if ($stmt_riwayat->execute()) {
            $_SESSION['pesan_sukses'] = "Tanggapan berhasil dikirim.";
        } else {
            $_SESSION['pesan_error'] = "Gagal menyimpan riwayat: " . $stmt_riwayat->error;
        }
        $stmt_riwayat->close();
    } else {
        $_SESSION['pesan_error'] = "Gagal mengirim tanggapan: " . $stmt_insert_tanggapan->error;
    }

    $stmt_insert_tanggapan->close();
    $conn->close();

    header("Location: data_pengaduan.php");
    exit;
} else {
    $_SESSION['pesan_error'] = "Data tidak lengkap.";
    header("Location: data_pengaduan.php");
    exit;
}
?>