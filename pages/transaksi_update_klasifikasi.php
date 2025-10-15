<?php
require_once '../config.php';

// Proteksi: Pastikan sudah login dan methodnya POST
if (!isset($_SESSION['user_id'])) {
    exit('Akses ditolak.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: transaksi_data.php');
    exit();
}

// Ambil data dari form modal
$transaksi_id = $_POST['transaksi_id'];
$klasifikasi_pajak_baru = $_POST['klasifikasi_pajak'];

// Validasi sederhana
if (empty($transaksi_id) || empty($klasifikasi_pajak_baru)) {
    $_SESSION['error_message'] = "Data tidak lengkap. Gagal memperbarui.";
    header('Location: transaksi_data.php');
    exit();
}

// Update data di database
$sql = "UPDATE transaksi SET klasifikasi_pajak = ? WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "si", $klasifikasi_pajak_baru, $transaksi_id);
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = "Klasifikasi pajak untuk transaksi ID #{$transaksi_id} berhasil diperbarui.";
    } else {
        $_SESSION['error_message'] = "Gagal memperbarui database: " . mysqli_error($koneksi);
    }
    mysqli_stmt_close($stmt);
} else {
    $_SESSION['error_message'] = "Gagal mempersiapkan query: " . mysqli_error($koneksi);
}

// Kembalikan ke halaman data transaksi
header('Location: transaksi_data.php');
exit();
?>