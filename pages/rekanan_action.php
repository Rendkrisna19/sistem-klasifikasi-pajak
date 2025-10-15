<?php
require_once '../config/database.php';

// Pastikan hanya bisa diakses dengan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: rekanan.php');
    exit();
}

$action = $_POST['action'] ?? '';

// Ambil data dari form
$id = $_POST['id'] ?? null;
$nama_perusahaan = $_POST['nama_perusahaan'] ?? '';
$npwp = $_POST['npwp'] ?? '';
$status_pkp = $_POST['status_pkp'] ?? '';
$kontak = $_POST['kontak'] ?? '';

switch ($action) {
    case 'tambah':
        $sql = "INSERT INTO rekanan (nama_perusahaan, npwp, status_pkp, kontak) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $nama_perusahaan, $npwp, $status_pkp, $kontak);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_message'] = "Data rekanan berhasil ditambahkan.";
        } else {
            $_SESSION['error_message'] = "Gagal menambahkan data: " . mysqli_error($koneksi);
        }
        break;

    case 'edit':
        $sql = "UPDATE rekanan SET nama_perusahaan=?, npwp=?, status_pkp=?, kontak=? WHERE id=?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $nama_perusahaan, $npwp, $status_pkp, $kontak, $id);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_message'] = "Data rekanan berhasil diperbarui.";
        } else {
            $_SESSION['error_message'] = "Gagal memperbarui data: " . mysqli_error($koneksi);
        }
        break;
}

// Untuk aksi hapus, kita gunakan GET agar lebih simpel dari link
if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $sql = "DELETE FROM rekanan WHERE id=?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_message'] = "Data rekanan berhasil dihapus.";
        } else {
            // Cek error jika data terikat dengan tabel transaksi
            if(mysqli_errno($koneksi) == 1451){
                 $_SESSION['error_message'] = "Gagal menghapus: Rekanan sudah digunakan dalam transaksi.";
            } else {
                 $_SESSION['error_message'] = "Gagal menghapus data: " . mysqli_error($koneksi);
            }
        }
    }
}


header('Location: rekanan.php');
exit();
?>