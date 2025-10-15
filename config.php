<?php
// FILE PUSAT KENDALI APLIKASI

// 1. Mulai Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Atur Timezone
date_default_timezone_set('Asia/Jakarta');

// 3. Panggil Koneksi Database
// Semua halaman akan memanggil file ini, jadi koneksi database cukup di sini.
require_once 'config/database.php';

// 4. Ambil data pengaturan sekali saja di sini
$PENGATURAN = get_pengaturan($koneksi);

?>