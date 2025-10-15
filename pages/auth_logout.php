<?php
session_start(); // Wajib ada untuk mengakses session
session_unset(); // Hapus semua variabel session
session_destroy(); // Hancurkan session

header("Location: ../index.php"); // Redirect ke halaman login
exit();
?>