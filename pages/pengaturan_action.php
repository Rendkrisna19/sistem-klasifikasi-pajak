<?php
// WAJIB DI ATAS: Panggil Pusat Kendali untuk dapatkan koneksi database.
require_once '../config.php';

// Pastikan sudah login sebelum memproses
if (!isset($_SESSION['user_id'])) {
    exit('Akses ditolak.');
}

// Pastikan hanya bisa diakses dengan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pengaturan.php');
    exit();
}

// Update Nama Sistem
$nama_sistem = $_POST['nama_sistem'];
$sql_nama = "UPDATE pengaturan SET setting_value = ? WHERE setting_key = 'nama_sistem'";
$stmt_nama = mysqli_prepare($koneksi, $sql_nama);
mysqli_stmt_bind_param($stmt_nama, "s", $nama_sistem);
mysqli_stmt_execute($stmt_nama);

// Update Tarif PPN
$tarif_ppn = $_POST['tarif_ppn'];
$sql_ppn = "UPDATE pengaturan SET setting_value = ? WHERE setting_key = 'tarif_ppn'";
$stmt_ppn = mysqli_prepare($koneksi, $sql_ppn);
mysqli_stmt_bind_param($stmt_ppn, "s", $tarif_ppn);
mysqli_stmt_execute($stmt_ppn);

// Proses Upload Logo jika ada file yang diupload
if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
    $target_dir = "../assets/images/";
    // Buat nama file yang unik untuk menghindari penimpaan file
    $image_name = "logo_" . time() . "." . pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION);
    $target_file = $target_dir . $image_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi sederhana
    $check = getimagesize($_FILES["logo"]["tmp_name"]);
    if($check !== false) {
        if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg" || $imageFileType == "gif" ) {
            if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
                // Hapus logo lama jika ada (agar tidak menumpuk sampah file)
                $old_logo_path = '../' . $PENGATURAN['path_logo'];
                if (file_exists($old_logo_path) && strpos($PENGATURAN['path_logo'], 'default') === false) {
                    unlink($old_logo_path);
                }
                
                // Update path logo baru di database
                $new_logo_path = "assets/images/" . $image_name;
                $sql_logo = "UPDATE pengaturan SET setting_value = ? WHERE setting_key = 'path_logo'";
                $stmt_logo = mysqli_prepare($koneksi, $sql_logo);
                mysqli_stmt_bind_param($stmt_logo, "s", $new_logo_path);
                mysqli_stmt_execute($stmt_logo);
            } else {
                $_SESSION['error_message'] = "Maaf, terjadi error saat mengupload file logo.";
            }
        } else {
            $_SESSION['error_message'] = "Maaf, hanya file JPG, JPEG, PNG & GIF yang diizinkan.";
        }
    } else {
        $_SESSION['error_message'] = "File yang diupload bukan gambar.";
    }
}

// Jika tidak ada error dari upload logo, set pesan sukses
if (!isset($_SESSION['error_message'])) {
    $_SESSION['success_message'] = "Pengaturan berhasil diperbarui.";
}

header('Location: pengaturan.php');
exit();
?>