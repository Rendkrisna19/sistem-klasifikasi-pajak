<?php
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cari user berdasarkan username
    $sql = "SELECT id, username, password, nama_lengkap FROM users WHERE username = '$username'";
    $query = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Jika password cocok, simpan data ke session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            
            // Redirect ke halaman dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            // Jika password salah
            $_SESSION['error_message'] = "Password yang Anda masukkan salah.";
            header("Location: ../index.php");
            exit();
        }
    } else {
        // Jika username tidak ditemukan
        $_SESSION['error_message'] = "Username tidak ditemukan.";
        header("Location: ../index.php");
        exit();
    }
} else {
    // Jika file diakses langsung
    header("Location: ../index.php");
    exit();
}
?>