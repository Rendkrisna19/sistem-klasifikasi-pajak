<?php
require_once '../config/database.php';

// Pastikan hanya bisa diakses dengan method POST untuk tambah/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $id = $_POST['id'] ?? null;
    $nama_kategori = $_POST['nama_kategori'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';

    switch ($action) {
        case 'tambah':
            $sql = "INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $nama_kategori, $keterangan);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success_message'] = "Kategori berhasil ditambahkan.";
            } else {
                $_SESSION['error_message'] = "Gagal menambahkan kategori: " . mysqli_error($koneksi);
            }
            break;

        case 'edit':
            $sql = "UPDATE kategori SET nama_kategori=?, keterangan=? WHERE id=?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "ssi", $nama_kategori, $keterangan, $id);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success_message'] = "Kategori berhasil diperbarui.";
            } else {
                $_SESSION['error_message'] = "Gagal memperbarui kategori: " . mysqli_error($koneksi);
            }
            break;
    }
}

// Untuk aksi hapus, kita gunakan GET
if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $sql = "DELETE FROM kategori WHERE id=?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_message'] = "Kategori berhasil dihapus.";
        } else {
            // Cek jika kategori terikat dengan tabel transaksi
            if(mysqli_errno($koneksi) == 1451){
                 $_SESSION['error_message'] = "Gagal menghapus: Kategori sudah digunakan dalam transaksi.";
            } else {
                 $_SESSION['error_message'] = "Gagal menghapus kategori: " . mysqli_error($koneksi);
            }
        }
    }
}

header('Location: kategori.php');
exit();
?>