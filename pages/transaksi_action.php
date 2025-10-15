<?php
require_once '../config.php'; // Pastikan file ini memanggil session_start() di baris paling atas

// ===================================================================
// BAGIAN UTAMA: MENANGANI SEMUA AKSI DARI FORM DAN LINK
// ===================================================================

// AKSI DARI FORM (METHOD POST) UNTUK MENAMBAH TRANSAKSI
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Validasi Sesi Pengguna Tepat di Awal Proses
    if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id']) || $_SESSION['user_id'] <= 0) {
        $_SESSION['error_message'] = "Sesi Anda tidak valid atau telah berakhir. Silakan login kembali.";
        header('Location: ../index.php');
        exit();
    }
    $user_id = (int)$_SESSION['user_id'];

    // 2. Validasi Input dari Form
    $tanggal_transaksi = $_POST['tanggal_transaksi'] ?? null;
    $rekanan_id = filter_input(INPUT_POST, 'rekanan_id', FILTER_VALIDATE_INT);
    $kategori_id = filter_input(INPUT_POST, 'kategori_id', FILTER_VALIDATE_INT);
    $uraian = trim($_POST['uraian'] ?? '');
    $nilai_transaksi = filter_input(INPUT_POST, 'nilai_transaksi', FILTER_VALIDATE_FLOAT);

    if (empty($tanggal_transaksi) || empty($rekanan_id) || empty($kategori_id) || empty($uraian) || $nilai_transaksi === null) {
        $_SESSION['error_message'] = "Semua kolom yang ditandai * wajib diisi dengan benar.";
        header('Location: transaksi_input.php');
        exit();
    }

    // 3. Proses Upload File (jika ada)
    $bukti_path = null;
    if (isset($_FILES['bukti_transaksi']) && $_FILES['bukti_transaksi']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['bukti_transaksi'];
        if ($file['size'] > 5 * 1024 * 1024) { // Maks 5MB
            $_SESSION['error_message'] = "Ukuran file bukti tidak boleh lebih dari 5 MB.";
            header('Location: transaksi_input.php');
            exit();
        }
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_extensions)) {
            $_SESSION['error_message'] = "Format file bukti harus berupa JPG, PNG, atau PDF.";
            header('Location: transaksi_input.php');
            exit();
        }
        
        $target_dir = "../uploads/bukti_transaksi/";
        if (!is_dir($target_dir)) @mkdir($target_dir, 0777, true);
        
        $safe_filename = "bukti_" . time() . "_" . bin2hex(random_bytes(8)) . "." . $file_extension;
        $target_file = $target_dir . $safe_filename;

        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            $bukti_path = "uploads/bukti_transaksi/" . $safe_filename;
        } else {
            $_SESSION['error_message'] = "Gagal memindahkan file yang di-upload. Cek perizinan folder server.";
            header('Location: transaksi_input.php');
            exit();
        }
    }

    // 4. Masukkan Data ke Database
    $sql_insert = "INSERT INTO transaksi (user_id, rekanan_id, kategori_id, tanggal_transaksi, uraian, nilai_transaksi, bukti_transaksi) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt_insert = mysqli_prepare($koneksi, $sql_insert);
    mysqli_stmt_bind_param($stmt_insert, "iiisids", $user_id, $rekanan_id, $kategori_id, $tanggal_transaksi, $uraian, $nilai_transaksi, $bukti_path);

    if (mysqli_stmt_execute($stmt_insert)) {
        $transaksi_id_baru = mysqli_insert_id($koneksi);

        if (function_exists('callAI')) {
            callAI($koneksi, $transaksi_id_baru); 
        }
        
        $_SESSION['success_message'] = "Transaksi baru berhasil disimpan.";
        header('Location: transaksi_data.php');
    } else {
        // Ini akan memberikan pesan error yang paling detail jika masih gagal
        $_SESSION['error_message'] = "DATABASE ERROR: Gagal menyimpan data. " . mysqli_stmt_error($stmt_insert);
        header('Location: transaksi_input.php');
    }
    exit();
}


// AKSI DARI LINK (METHOD GET) UNTUK MENGHAPUS TRANSAKSI
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] == 'hapus') {
    
    // Validasi sesi sebelum menghapus
    if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id']) || $_SESSION['user_id'] <= 0) {
        $_SESSION['error_message'] = "Sesi tidak valid. Silakan login kembali.";
        header('Location: ../index.php');
        exit();
    }
    
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        // Hapus file bukti terkait (jika ada)
        $stmt_path = mysqli_prepare($koneksi, "SELECT bukti_transaksi FROM transaksi WHERE id = ?");
        mysqli_stmt_bind_param($stmt_path, "i", $id);
        mysqli_stmt_execute($stmt_path);
        $result_path = mysqli_stmt_get_result($stmt_path);
        $row = mysqli_fetch_assoc($result_path);
        if ($row && !empty($row['bukti_transaksi']) && file_exists('../' . $row['bukti_transaksi'])) {
            @unlink('../' . $row['bukti_transaksi']);
        }

        // Hapus data dari database
        $stmt_delete = mysqli_prepare($koneksi, "DELETE FROM transaksi WHERE id = ?");
        mysqli_stmt_bind_param($stmt_delete, "i", $id);
        if (mysqli_stmt_execute($stmt_delete)) {
            $_SESSION['success_message'] = "Transaksi berhasil dihapus.";
        } else {
            $_SESSION['error_message'] = "Gagal menghapus transaksi. " . mysqli_stmt_error($stmt_delete);
        }
    } else {
        $_SESSION['error_message'] = "ID transaksi tidak valid.";
    }
    header('Location: transaksi_data.php');
    exit();
}


// --- FUNGSI BANTUAN UNTUK MEMANGGIL AI ---
// Pastikan fungsi ini tidak dipanggil di tempat lain selain setelah data berhasil disimpan
function callAI($koneksi, $transaksi_id) {
    // Kode fungsi callAI Anda (tidak ada perubahan)
    $query_ai = "SELECT t.uraian, t.nilai_transaksi, r.status_pkp FROM transaksi t JOIN rekanan r ON t.rekanan_id = r.id WHERE t.id = ?";
    $stmt_ai = mysqli_prepare($koneksi, $query_ai);
    mysqli_stmt_bind_param($stmt_ai, "i", $transaksi_id);
    mysqli_stmt_execute($stmt_ai);
    $result_ai = mysqli_stmt_get_result($stmt_ai);
    $data_to_predict = mysqli_fetch_assoc($result_ai);

    if ($data_to_predict) {
        $json_data = json_encode($data_to_predict);
        $ch = curl_init('http://127.0.0.1:5000/predict');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $response = curl_exec($ch);
        
        $prediksi_final = 'Menunggu Klasifikasi';
        if (curl_errno($ch)) {
            $prediksi_final = 'Gagal Terhubung ke AI';
        } else {
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($http_code == 200) {
                $result_from_ai = json_decode($response, true);
                $prediksi_final = $result_from_ai['prediksi'] ?? 'AI Error: Format Tidak Sesuai';
            } else {
                $prediksi_final = 'AI Service Error (Code: ' . $http_code . ')';
            }
        }
        curl_close($ch);

        $sql_update = "UPDATE transaksi SET klasifikasi_pajak = ? WHERE id = ?";
        $stmt_update = mysqli_prepare($koneksi, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "si", $prediksi_final, $transaksi_id);
        mysqli_stmt_execute($stmt_update);
    }
}

// Jika tidak ada aksi yang cocok, kembalikan ke halaman utama
header('Location: dashboard.php');
exit();
?>