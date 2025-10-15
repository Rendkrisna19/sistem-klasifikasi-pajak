<?php
require_once '../config.php';

// Cek jika aksi adalah excel, redirect ke script export
if (isset($_GET['action']) && $_GET['action'] == 'excel') {
    // Bangun query string untuk dilempar ke script export
    $query_params = http_build_query($_GET);
    header("Location: laporan_export_excel.php?{$query_params}");
    exit();
}

// Ambil dan amankan parameter filter
$tanggal_mulai = $_GET['tanggal_mulai'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-t');
$rekanan_id = $_GET['rekanan_id'] ?? '';
$jenis_pajak = $_GET['jenis_pajak'] ?? '';

// Bangun query SQL berdasarkan filter
$sql = "SELECT t.*, r.nama_perusahaan 
        FROM transaksi t 
        JOIN rekanan r ON t.rekanan_id = r.id
        WHERE (t.tanggal_transaksi BETWEEN ? AND ?)";

$params = [$tanggal_mulai, $tanggal_akhir];
$types = "ss";

if (!empty($rekanan_id)) {
    $sql .= " AND t.rekanan_id = ?";
    $params[] = $rekanan_id;
    $types .= "i";
}
if (!empty($jenis_pajak)) {
    $sql .= " AND t.klasifikasi_pajak LIKE ?";
    $params[] = '%' . $jenis_pajak . '%';
    $types .= "s";
}
$sql .= " ORDER BY t.tanggal_transaksi ASC";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Ambil info nama rekanan jika difilter
$nama_rekanan_filter = 'Semua Rekanan';
if (!empty($rekanan_id)) {
    $q_rekanan = mysqli_query($koneksi, "SELECT nama_perusahaan FROM rekanan WHERE id = $rekanan_id");
    $d_rekanan = mysqli_fetch_assoc($q_rekanan);
    $nama_rekanan_filter = $d_rekanan['nama_perusahaan'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pajak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto p-8 bg-white">
        <div class="text-center border-b-2 pb-4 mb-6">
            <h1 class="text-2xl font-bold">Laporan Transaksi Pajak</h1>
            <h2 class="text-lg"><?= htmlspecialchars($PENGATURAN['nama_sistem']) ?></h2>
            <p class="text-sm text-gray-600">Periode: <?= date('d M Y', strtotime($tanggal_mulai)) ?> - <?= date('d M Y', strtotime($tanggal_akhir)) ?></p>
        </div>

        <div class="mb-4 text-sm">
            <p><strong>Rekanan:</strong> <?= htmlspecialchars($nama_rekanan_filter) ?></p>
            <p><strong>Jenis Pajak:</strong> <?= !empty($jenis_pajak) ? htmlspecialchars($jenis_pajak) : 'Semua Jenis' ?></p>
        </div>

        <table class="w-full table-auto border border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2 text-sm">No</th>
                    <th class="border p-2 text-sm text-left">Tanggal</th>
                    <th class="border p-2 text-sm text-left">Uraian</th>
                    <th class="border p-2 text-sm text-left">Rekanan</th>
                    <th class="border p-2 text-sm text-center">Klasifikasi</th>
                    <th class="border p-2 text-sm text-right">Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; $total_nilai = 0; if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="text-sm">
                            <td class="border p-2 text-center"><?= $no++ ?></td>
                            <td class="border p-2"><?= date('d/m/Y', strtotime($row['tanggal_transaksi'])) ?></td>
                            <td class="border p-2"><?= htmlspecialchars($row['uraian']) ?></td>
                            <td class="border p-2"><?= htmlspecialchars($row['nama_perusahaan']) ?></td>
                            <td class="border p-2 text-center"><?= htmlspecialchars($row['klasifikasi_pajak']) ?></td>
                            <td class="border p-2 text-right">Rp <?= number_format($row['nilai_transaksi']) ?></td>
                        </tr>
                        <?php $total_nilai += $row['nilai_transaksi']; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Tidak ada data untuk periode dan filter yang dipilih.</td></tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="font-bold bg-gray-100">
                    <td colspan="5" class="border p-2 text-right">Total Nilai Transaksi</td>
                    <td class="border p-2 text-right">Rp <?= number_format($total_nilai) ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-8 text-right no-print">
            <button onclick="window.print()" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Cetak Laporan</button>
        </div>
    </div>
</body>
</html>