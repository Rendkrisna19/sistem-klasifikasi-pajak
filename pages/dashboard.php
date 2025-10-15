<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$title = "Dashboard";
$nama_user = htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Pengguna');

// ================== DATA DASHBOARD (VERSI AKURAT FINAL) ==================
// $bulan_ini = date('Y-m'); // Baris asli kita nonaktifkan sementara
$bulan_ini = '2024-04'; // <--- UBAH MENJADI INI untuk melihat data April 2024
// KARTU STATISTIK: Menjumlahkan nilai dari kolom-kolom baru yang spesifik.
// Ini adalah perbaikan utama untuk akurasi data.
$query_stat_bulan_ini = "
    SELECT
        COUNT(id) AS total_transaksi,
        COALESCE(SUM(nilai_ppn), 0) AS total_ppn,
        COALESCE(SUM(nilai_pph21 + nilai_pph22 + nilai_pph23 + nilai_pph4_2), 0) AS total_pph
    FROM transaksi
    WHERE DATE_FORMAT(tanggal_transaksi, '%Y-%m') = ?
";
$stmt_stat = mysqli_prepare($koneksi, $query_stat_bulan_ini);
mysqli_stmt_bind_param($stmt_stat, "s", $bulan_ini);
mysqli_stmt_execute($stmt_stat);
$stat_bulan_ini = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_stat));

$total_transaksi_bulan_ini = $stat_bulan_ini['total_transaksi'] ?? 0;
$total_ppn = $stat_bulan_ini['total_ppn'] ?? 0;
$total_pph = $stat_bulan_ini['total_pph'] ?? 0;

// TOTAL REKANAN: Query ini sudah benar dan tidak perlu diubah.
$total_rekanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id) AS total FROM rekanan"))['total'] ?? 0;

// GRAFIK TREN 6 BULAN: Query ini sudah benar, hanya diubah ke prepared statement.
$tren_labels = []; $tren_data = [];
for ($i = 5; $i >= 0; $i--) {
    $bulan = date('Y-m', strtotime("-$i months"));
    $tren_labels[] = date('M Y', strtotime("-$i months"));
    
    $stmt_tren = mysqli_prepare($koneksi, "SELECT COUNT(id) AS total FROM transaksi WHERE DATE_FORMAT(tanggal_transaksi, '%Y-%m') = ?");
    mysqli_stmt_bind_param($stmt_tren, "s", $bulan);
    mysqli_stmt_execute($stmt_tren);
    $hasil_tren = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_tren))['total'] ?? 0;
    $tren_data[] = (int)$hasil_tren;
}

// GRAFIK KOMPOSISI: Menghitung jumlah transaksi yang memiliki nilai di kolom pajak spesifik.
$query_komposisi = "
    SELECT
        SUM(CASE WHEN nilai_ppn > 0 THEN 1 ELSE 0 END) AS count_ppn,
        SUM(CASE WHEN (nilai_pph21 + nilai_pph22 + nilai_pph23 + nilai_pph4_2) > 0 THEN 1 ELSE 0 END) AS count_pph,
        SUM(CASE WHEN nilai_pajak_daerah > 0 THEN 1 ELSE 0 END) AS count_daerah
    FROM transaksi
";
$hasil_komposisi = mysqli_fetch_assoc(mysqli_query($koneksi, $query_komposisi));
$pajak_counts = [
    'Transaksi PPN'          => (int)($hasil_komposisi['count_ppn'] ?? 0),
    'Transaksi PPh'          => (int)($hasil_komposisi['count_pph'] ?? 0),
    'Transaksi Pajak Daerah' => (int)($hasil_komposisi['count_daerah'] ?? 0),
];

// TABEL TRANSAKSI TERBARU: Query ini sudah benar dan tidak perlu diubah.
$transaksi_terbaru_result = mysqli_query($koneksi, "SELECT t.*, r.nama_perusahaan FROM transaksi t JOIN rekanan r ON t.rekanan_id = r.id ORDER BY t.tanggal_transaksi DESC, t.id DESC LIMIT 5");

// ================== LAYOUT HTML & JAVASCRIPT ==================
require_once '../templates/header.php';
require_once '../templates/sidebar.php';
?>

<main class="flex-1 overflow-y-auto bg-gray-50">
    <div class="p-6 md:p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, <?= $nama_user ?>! 👋</h1>
            <p class="mt-1 text-gray-600">Berikut adalah ringkasan akurat aktivitas sistem pajak Anda.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div class="p-6 bg-white rounded-xl shadow-md flex items-center space-x-4">
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Transaksi Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800"><?= number_format((int)$total_transaksi_bulan_ini) ?></p>
                </div>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-md flex items-center space-x-4">
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Rekanan</p>
                    <p class="text-2xl font-bold text-gray-800"><?= number_format((int)$total_rekanan) ?></p>
                </div>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-md flex items-center space-x-4">
                <div class="p-3 bg-yellow-100 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total PPN Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800">Rp <?= number_format((float)$total_ppn, 0, ',', '.') ?></p>
                </div>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-md flex items-center space-x-4">
                <div class="p-3 bg-red-100 rounded-full">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total PPh Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800">Rp <?= number_format((float)$total_pph, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
            <div class="lg:col-span-2 p-6 bg-white rounded-xl shadow-md">
                <h3 class="font-bold text-gray-800">Tren Transaksi (6 Bulan Terakhir)</h3>
                <canvas id="trenTransaksiChart" class="mt-4"></canvas>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-md">
                <h3 class="font-bold text-gray-800">Komposisi Transaksi Pajak</h3>
                <canvas id="komposisiPajakChart" class="mt-4"></canvas>
            </div>
        </div>

        <div class="mt-8 bg-white p-6 rounded-xl shadow-md">
            <h3 class="font-bold text-gray-800 mb-4">Transaksi Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="text-left text-sm text-gray-500">
                            <th class="p-2">Tanggal</th>
                            <th class="p-2">Uraian</th>
                            <th class="p-2">Rekanan</th>
                            <th class="p-2">Total Pajak</th>
                            <th class="p-2 text-center">Klasifikasi AI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($transaksi_terbaru_result && mysqli_num_rows($transaksi_terbaru_result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($transaksi_terbaru_result)): ?>
                                <tr class="border-t">
                                    <td class="p-2 text-sm text-gray-700 whitespace-nowrap"><?= date('d M Y', strtotime($row['tanggal_transaksi'])) ?></td>
                                    <td class="p-2 text-sm text-gray-700"><?= htmlspecialchars(mb_strimwidth($row['uraian'], 0, 40, '...')) ?></td>
                                    <td class="p-2 text-sm text-gray-700 whitespace-nowrap"><?= htmlspecialchars($row['nama_perusahaan']) ?></td>
                                    <td class="p-2 text-sm text-gray-800 font-medium whitespace-nowrap">Rp <?= number_format($row['nilai_transaksi'], 0, ',', '.') ?></td>
                                    <td class="p-2 text-center">
                                        <span class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                            <?= htmlspecialchars($row['klasifikasi_pajak']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="p-4 text-center text-sm text-gray-500">Belum ada transaksi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Kode JavaScript ini sudah benar dan akan bekerja dengan data PHP yang baru.
    const trenLabels = <?= json_encode($tren_labels) ?>;
    const trenData   = <?= json_encode($tren_data) ?>;
    const komposisiData = <?= json_encode(array_values($pajak_counts)) ?>;
    const komposisiLabels = <?= json_encode(array_keys($pajak_counts)) ?>;

    new Chart(document.getElementById('trenTransaksiChart').getContext('2d'), {
        type: 'bar', data: { labels: trenLabels, datasets: [{ label: 'Jumlah Transaksi', data: trenData, backgroundColor: 'rgba(59, 130, 246, 0.6)', borderColor: 'rgba(59, 130, 246, 1)', borderWidth: 1, borderRadius: 5 }] },
        options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }, responsive: true, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('komposisiPajakChart').getContext('2d'), {
        type: 'doughnut', data: { labels: komposisiLabels, datasets: [{ data: komposisiData, backgroundColor: ['rgba(52, 211, 153, 0.7)', 'rgba(239, 68, 68, 0.7)', 'rgba(251, 191, 45, 0.7)'], borderColor: '#ffffff', borderWidth: 2 }] },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
</script>

<?php require_once '../templates/footer.php'; ?>