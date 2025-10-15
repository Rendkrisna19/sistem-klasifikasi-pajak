<?php
// Mulai session di file config agar semua file yang meng-include ini otomatis punya session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$user = 'root'; // Sesuaikan dengan username database Anda
$pass = '';     // Sesuaikan dengan password database Anda
$db   = 'db_pajak_disperdagin';

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi helper untuk mengambil data pengaturan (logo & nama sistem)
function get_pengaturan($koneksi) {
    $pengaturan = [];
    $sql = "SELECT * FROM pengaturan";
    $query = mysqli_query($koneksi, $sql);
    while($row = mysqli_fetch_assoc($query)) {
        $pengaturan[$row['setting_key']] = $row['setting_value'];
    }
    return $pengaturan;
}
?>