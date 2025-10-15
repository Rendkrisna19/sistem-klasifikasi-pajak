<?php
require_once 'config/database.php';

echo "<pre>"; // Untuk tampilan yang lebih rapi

// --- DETAIL ADMIN ---
$nama_lengkap = 'Administrator';
$username     = 'admin';
$password     = 'admin123'; // Password yang akan dibuat

// --- PROSES ---
echo "Memulai proses pembuatan akun admin...\n";

// 1. Hash password untuk keamanan
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo "Password '{$password}' berhasil di-hash.\n";

// 2. Cek apakah username sudah ada
$stmt_check = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt_check, "s", $username);
mysqli_stmt_execute($stmt_check);
mysqli_stmt_store_result($stmt_check);

if (mysqli_stmt_num_rows($stmt_check) > 0) {
    echo "❌ ERROR: Username '{$username}' sudah ada di database.\n";
    echo "Proses dihentikan.\n";
} else {
    // 3. Jika belum ada, masukkan data admin baru
    echo "Username '{$username}' tersedia, melanjutkan proses...\n";
    $sql = "INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)";
    
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $nama_lengkap, $username, $hashed_password);

    if (mysqli_stmt_execute($stmt)) {
        echo "✅ BERHASIL: Akun admin berhasil dibuat.\n";
        echo "   - Username: {$username}\n";
        echo "   - Password: {$password}\n\n";
        echo "🔥 PENTING: Segera hapus file 'akun_admin_pertama.php' ini dari server Anda demi keamanan!\n";
    } else {
        echo "❌ GAGAL: Terjadi kesalahan saat menyimpan ke database: " . mysqli_error($koneksi) . "\n";
    }
    mysqli_stmt_close($stmt);
}

mysqli_stmt_close($stmt_check);
mysqli_close($koneksi);

echo "</pre>";
?>