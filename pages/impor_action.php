<?php
// ===================================================================
// SETUP AWAL
// ===================================================================
require_once '../config.php';       // Wajib ada session_start() di sini
require_once '../vendor/autoload.php'; // Wajib ada setelah instalasi Composer

use PhpOffice\PhpSpreadsheet\IOFactory;

header('Content-Type: application/json');

function json_response($is_success, $message, $data = []) {
    echo json_encode(array_merge(['success' => $is_success, 'message' => $message], $data));
    exit();
}

// ===================================================================
// BLOK 1: VALIDASI KEAMANAN & FILE UPLOAD
// ===================================================================
if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
    json_response(false, 'Sesi tidak valid. Silakan login kembali.');
}
$user_id = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['file_excel']) || $_FILES['file_excel']['error'] !== UPLOAD_ERR_OK) {
    json_response(false, 'Request tidak valid atau terjadi error saat upload file.');
}

// ===================================================================
// BLOK 2: PROSES INTI FILE EXCEL
// ===================================================================
$file_tmp_path = $_FILES['file_excel']['tmp_name'];
try {
    $spreadsheet = IOFactory::load($file_tmp_path);
    $sheet = $spreadsheet->getActiveSheet();
    $highestRow = $sheet->getHighestRow();

    $imported_count = 0; $skipped_count = 0; $errors_arr = [];

    // Proses data baris per baris, mulai dari baris 11
    for ($row_num = 11; $row_num <= $highestRow; $row_num++) {
        $uraian = trim($sheet->getCell('C' . $row_num)->getCalculatedValue() ?? '');
        if (empty($uraian) || str_contains(strtoupper($uraian), 'JML')) continue;

        $tanggal_excel = $sheet->getCell('B' . $row_num)->getCalculatedValue();

        // MODIFIKASI: Ambil nilai dari setiap kolom pajak di Excel secara terpisah
        $pajak_values = [
            'nilai_pph21' => (float)($sheet->getCell('D' . $row_num)->getCalculatedValue() ?? 0),
            'nilai_pph22' => (float)($sheet->getCell('E' . $row_num)->getCalculatedValue() ?? 0),
            'nilai_pph23' => (float)($sheet->getCell('F' . $row_num)->getCalculatedValue() ?? 0),
            'nilai_pph4_2' => (float)($sheet->getCell('G' . $row_num)->getCalculatedValue() ?? 0),
            'nilai_ppn' => (float)($sheet->getCell('H' . $row_num)->getCalculatedValue() ?? 0),
            'nilai_pajak_daerah' => (float)($sheet->getCell('I' . $row_num)->getCalculatedValue() ?? 0),
        ];
        
        // Hitung total nilai transaksi dari semua pajak
        $total_nilai_transaksi = array_sum($pajak_values);

        if (empty($tanggal_excel) || !is_numeric($tanggal_excel) || $total_nilai_transaksi <= 0) {
            $skipped_count++; continue;
        }

        try {
            $tanggal_transaksi = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggal_excel)->format('Y-m-d');
        } catch (\Exception $e) {
            $skipped_count++; continue;
        }

        $nama_rekanan = extractNamaRekanan($uraian);
        $rekanan_id = getOrCreateRekanan($koneksi, $nama_rekanan);
        $kategori_id = getOrCreateKategori($koneksi, 'Hasil Impor Excel');
        
        // MODIFIKASI: Siapkan query INSERT dengan kolom-kolom pajak yang baru
        $sql = "INSERT INTO transaksi (user_id, rekanan_id, kategori_id, tanggal_transaksi, uraian, nilai_transaksi, nilai_ppn, nilai_pph21, nilai_pph22, nilai_pph23, nilai_pph4_2, nilai_pajak_daerah) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        
        // MODIFIKASI: Bind semua parameter nilai pajak
        mysqli_stmt_bind_param($stmt, "iiisiddddddd", 
            $user_id, $rekanan_id, $kategori_id, $tanggal_transaksi, $uraian, 
            $total_nilai_transaksi, 
            $pajak_values['nilai_ppn'], 
            $pajak_values['nilai_pph21'], 
            $pajak_values['nilai_pph22'], 
            $pajak_values['nilai_pph23'], 
            $pajak_values['nilai_pph4_2'], 
            $pajak_values['nilai_pajak_daerah']
        );
        
        if (mysqli_stmt_execute($stmt)) {
            $imported_count++;
            $transaksi_id_baru = mysqli_insert_id($koneksi);
            callAI($koneksi, $transaksi_id_baru); // Fungsi AI tetap bisa dipanggil
        } else {
            $errors_arr[] = "Baris {$row_num}: Gagal simpan DB. " . mysqli_stmt_error($stmt);
            $skipped_count++;
        }
    }

    json_response(true, "Proses impor selesai!", ['imported' => $imported_count, 'skipped' => $skipped_count, 'errors' => $errors_arr]);

} catch (\Exception $e) {
    json_response(false, 'Gagal memproses file Excel: ' . $e->getMessage());
}

// ===================================================================
// BLOK 3: FUNGSI-FUNGSI BANTUAN
// ===================================================================

function getOrCreateRekanan($koneksi, $nama_perusahaan) {
    $nama_perusahaan = trim($nama_perusahaan);
    if (empty($nama_perusahaan)) {
        $nama_perusahaan = 'Rekanan Umum (Impor)';
    }

    // PENCEGAHAN UTAMA untuk error 'Data too long'
    $nama_perusahaan = mb_substr($nama_perusahaan, 0, 255);

    // Cek apakah rekanan sudah ada
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM rekanan WHERE nama_perusahaan = ?");
    mysqli_stmt_bind_param($stmt, "s", $nama_perusahaan);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        return $row['id']; // Kembalikan ID yang sudah ada
    } else {
        // Jika tidak ada, buat baru
        $stmt_insert = mysqli_prepare($koneksi, "INSERT INTO rekanan (nama_perusahaan, npwp, status_pkp, kontak) VALUES (?, ?, 'PKP', 'Diimpor')");
        $default_npwp = '00.000.000.0-000.000';
        mysqli_stmt_bind_param($stmt_insert, "ss", $nama_perusahaan, $default_npwp);
        mysqli_stmt_execute($stmt_insert);
        return mysqli_insert_id($koneksi); // Kembalikan ID baru
    }
}

function getOrCreateKategori($koneksi, $nama_kategori) {
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM kategori WHERE nama_kategori = ?");
    mysqli_stmt_bind_param($stmt, "s", $nama_kategori);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        return $row['id'];
    } else {
        $stmt_insert = mysqli_prepare($koneksi, "INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
        $keterangan = 'Dibuat otomatis oleh sistem impor.';
        mysqli_stmt_bind_param($stmt_insert, "ss", $nama_kategori, $keterangan);
        mysqli_stmt_execute($stmt_insert);
        return mysqli_insert_id($koneksi);
    }
}

function extractNamaRekanan($uraian) {
    // Regex ini mencoba mencari teks setelah kata 'KEPADA'
    if (preg_match('/KEPADA\s+(.*?)(?:\s+NTPN|\s+E-BILLING|\s+CAB\.|\s+CV\.|\s+PT\.|$)/i', $uraian, $matches)) {
        return trim($matches[1]);
    }
    return ''; // Kembalikan string kosong jika tidak ditemukan
}

function callAI($koneksi, $transaksi_id) {
    // Fungsi AI ini tidak diubah, diasumsikan sudah berjalan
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
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $response = curl_exec($ch);
        
        $prediksi_final = 'Menunggu Klasifikasi';
        if (!curl_errno($ch)) {
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($http_code == 200) {
                $result_from_ai = json_decode($response, true);
                $prediksi_final = $result_from_ai['prediksi'] ?? 'AI Gagal Memproses';
            } else {
                 $prediksi_final = 'AI Service Error';
            }
        } else {
            $prediksi_final = 'Gagal Terhubung ke AI';
        }
        curl_close($ch);

        $stmt_update = mysqli_prepare($koneksi, "UPDATE transaksi SET klasifikasi_pajak = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt_update, "si", $prediksi_final, $transaksi_id);
        mysqli_stmt_execute($stmt_update);
    }
}
?>