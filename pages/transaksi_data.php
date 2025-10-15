<?php
// Konfigurasi & sesi
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }

$title = "Data Transaksi";

// ===================== FILTER & PENCARIAN =====================
$search_keyword = trim($_GET['search'] ?? '');
$date_from = $_GET['from'] ?? '';
$date_to   = $_GET['to'] ?? '';
$klasifikasi = $_GET['tax'] ?? ''; // PPN / PPh / Pajak Daerah / Lainnya / '' (all)

// Sanitasi basic
$search_safe = mysqli_real_escape_string($koneksi, $search_keyword);
$date_from_safe = mysqli_real_escape_string($koneksi, $date_from);
$date_to_safe   = mysqli_real_escape_string($koneksi, $date_to);
$tax_safe       = mysqli_real_escape_string($koneksi, $klasifikasi);

// WHERE builder
$where = [];
if ($search_safe !== '') {
  $like = '%' . $search_safe . '%';
  $like = "'" . mysqli_real_escape_string($koneksi, $like) . "'";
  $where[] = "(t.uraian LIKE {$like} OR r.nama_perusahaan LIKE {$like} OR t.klasifikasi_pajak LIKE {$like})";
}
if ($date_from_safe !== '') {
  $where[] = "t.tanggal_transaksi >= '" . $date_from_safe . "'";
}
if ($date_to_safe !== '') {
  $where[] = "t.tanggal_transaksi <= '" . $date_to_safe . "'";
}
if ($tax_safe !== '') {
  if ($tax_safe === 'Lainnya') {
    $where[] = "(t.klasifikasi_pajak NOT LIKE '%PPN%' AND t.klasifikasi_pajak NOT LIKE '%PPh%' AND t.klasifikasi_pajak NOT LIKE '%Pajak Daerah%')";
  } else {
    $where[] = "t.klasifikasi_pajak LIKE '%" . $tax_safe . "%'";
  }
}
$where_clause = count($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

// ===================== PAGINATION =====================
$per_page = max(1, (int)($_GET['per_page'] ?? 10));
$page     = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page - 1) * $per_page;

// Total rows (untuk pagination)
$sql_count = "SELECT COUNT(*) AS total
              FROM transaksi t
              JOIN rekanan r ON t.rekanan_id = r.id
              $where_clause";
$total_rows = (int)(mysqli_fetch_assoc(mysqli_query($koneksi, $sql_count))['total'] ?? 0);
$total_pages = max(1, (int)ceil($total_rows / $per_page));

// Query utama
$sql = "SELECT t.*, r.nama_perusahaan
        FROM transaksi t
        JOIN rekanan r ON t.rekanan_id = r.id
        $where_clause
        ORDER BY t.tanggal_transaksi DESC, t.id DESC
        LIMIT $per_page OFFSET $offset";
$result = mysqli_query($koneksi, $sql);

// Helper teks
function potong_teks($teks, $panjang = 60, $akhiran = '...') {
  $teks = (string)$teks;
  return (mb_strlen($teks) > $panjang) ? (mb_substr($teks, 0, $panjang) . $akhiran) : $teks;
}

// Template
require_once '../templates/header.php';
require_once '../templates/sidebar.php';
?>

<main class="flex-1 overflow-y-auto bg-gray-50">
  <!-- Header strip -->
  <div class="bg-white border-b">
    <div class="px-6 py-4 flex items-start md:items-center justify-between gap-4 flex-col md:flex-row">
      <div>
        <nav class="text-sm text-gray-500">
          <ol class="flex items-center gap-2">
            <li><a href="dashboard.php" class="hover:text-gray-700">Dashboard</a></li>
            <li class="opacity-60">/</li>
            <li class="text-gray-700 font-medium">Data Transaksi</li>
          </ol>
        </nav>
        <h1 class="mt-2 text-2xl md:text-3xl font-bold text-gray-800">Data Transaksi</h1>
        <p class="text-gray-600 mt-1">Kelola transaksi Anda. Gunakan pencarian & filter untuk mempermudah.</p>
      </div>
      <a href="transaksi_input.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-djp-kuning hover:bg-yellow-400 text-black font-semibold shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Transaksi
      </a>
    </div>
  </div>

  <div class="p-6 md:p-8">
    <!-- Flash -->
    <?php if (isset($_SESSION['success_message']) || isset($_SESSION['import_status'])): ?>
      <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
        <?= $_SESSION['success_message'] ?? '' ?> <?= $_SESSION['import_status'] ?? '' ?>
      </div>
      <?php unset($_SESSION['success_message'], $_SESSION['import_status']); ?>
    <?php endif; ?>

    <!-- Filter bar -->
    <form action="transaksi_data.php" method="GET" class="bg-white border rounded-xl shadow-sm p-4 md:p-5">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
        <div class="md:col-span-4">
          <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
          <input type="text" name="search" value="<?= htmlspecialchars($search_keyword) ?>"
                 class="w-full p-2.5 border border-gray-300 rounded-md focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40"
                 placeholder="Uraian / Rekanan / Klasifikasi"/>
        </div>
        <div class="md:col-span-2">
          <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
          <input type="date" name="from" value="<?= htmlspecialchars($date_from) ?>"
                 class="w-full p-2.5 border border-gray-300 rounded-md focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40"/>
        </div>
        <div class="md:col-span-2">
          <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
          <input type="date" name="to" value="<?= htmlspecialchars($date_to) ?>"
                 class="w-full p-2.5 border border-gray-300 rounded-md focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40"/>
        </div>
        <div class="md:col-span-2">
          <label class="block text-xs font-medium text-gray-600 mb-1">Klasifikasi</label>
          <select name="tax" class="w-full p-2.5 border border-gray-300 rounded-md focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40">
            <option value="">Semua</option>
            <option value="PPN" <?= $klasifikasi==='PPN'?'selected':'' ?>>PPN</option>
            <option value="PPh" <?= $klasifikasi==='PPh'?'selected':'' ?>>PPh</option>
            <option value="Pajak Daerah" <?= $klasifikasi==='Pajak Daerah'?'selected':'' ?>>Pajak Daerah</option>
            <option value="Lainnya" <?= $klasifikasi==='Lainnya'?'selected':'' ?>>Lainnya</option>
          </select>
        </div>
        <div class="md:col-span-2">
          <label class="block text-xs font-medium text-gray-600 mb-1">Baris/halaman</label>
          <select name="per_page" class="w-full p-2.5 border border-gray-300 rounded-md focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40">
            <?php foreach ([10,20,50,100] as $opt): ?>
              <option value="<?= $opt ?>" <?= $per_page==$opt?'selected':'' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="md:col-span-12 flex items-center gap-3 pt-1">
          <button type="submit" class="px-4 py-2 rounded-md bg-djp-kuning hover:bg-yellow-400 text-black font-semibold">Terapkan</button>
          <a href="transaksi_data.php" class="px-4 py-2 rounded-md border bg-white hover:bg-gray-50">Reset</a>
          <span class="ml-auto text-sm text-gray-500">Total: <strong><?= number_format($total_rows) ?></strong> data</span>
        </div>
      </div>
    </form>

    <!-- Tabel -->
    <div class="mt-6 bg-white p-0 rounded-xl shadow-md border overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full table-auto">
          <thead class="bg-gray-50 border-b">
            <tr>
              <th class="p-3 text-xs font-semibold tracking-wide text-left text-gray-600 uppercase">Tanggal</th>
              <th class="p-3 text-xs font-semibold tracking-wide text-left text-gray-600 uppercase">Uraian</th>
              <th class="p-3 text-xs font-semibold tracking-wide text-left text-gray-600 uppercase">Rekanan</th>
              <th class="p-3 text-xs font-semibold tracking-wide text-right text-gray-600 uppercase">Nilai</th>
              <th class="p-3 text-xs font-semibold tracking-wide text-center text-gray-600 uppercase">Klasifikasi</th>
              <th class="p-3 text-xs font-semibold tracking-wide text-center text-gray-600 uppercase">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
              <?php
                $nilai = (float)($row['nilai_transaksi'] ?? 0);
                $klasifikasi = (string)($row['klasifikasi_pajak'] ?? '');
                $badge = 'bg-gray-200 text-gray-800';
                if (stripos($klasifikasi,'ppn')!==false || stripos($klasifikasi,'pph')!==false) $badge = 'bg-green-200 text-green-800';
                elseif (stripos($klasifikasi,'manual')!==false || stripos($klasifikasi,'gagal')!==false) $badge = 'bg-red-200 text-red-800';
              ?>
              <tr class="border-b hover:bg-gray-50">
                <td class="p-3 text-sm text-gray-700 whitespace-nowrap"><?= date('d M Y', strtotime($row['tanggal_transaksi'])) ?></td>
                <td class="p-3 text-sm text-gray-700"><?= htmlspecialchars(potong_teks($row['uraian'], 60)) ?></td>
                <td class="p-3 text-sm text-gray-700 whitespace-nowrap"><?= htmlspecialchars($row['nama_perusahaan']) ?></td>
                <td class="p-3 text-sm text-gray-800 text-right whitespace-nowrap">Rp <?= number_format($nilai, 0, ',', '.') ?></td>
                <td class="p-3 text-sm text-center">
                  <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-semibold uppercase tracking-wide <?= $badge ?>">
                    <?= htmlspecialchars($klasifikasi) ?>
                  </span>
                </td>
                <td class="p-3 text-sm text-center whitespace-nowrap">
                  <!-- Detail -->
                  <button onclick="openDetailModal('<?= htmlspecialchars(addslashes($row['uraian'])) ?>')"
                          class="inline-flex items-center justify-center w-8 h-8 rounded-md hover:bg-gray-100 text-gray-600"
                          title="Lihat uraian lengkap">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                      <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.022 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                    </svg>
                  </button>
                  <!-- Edit -->
                  <button onclick="openEditModal(<?= (int)$row['id'] ?>, '<?= htmlspecialchars(addslashes($klasifikasi)) ?>')"
                          class="inline-flex items-center justify-center w-8 h-8 rounded-md hover:bg-gray-100 text-blue-600"
                          title="Edit klasifikasi pajak">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1 0v14m-6-4h10" />
                    </svg>
                  </button>
                  <!-- Hapus -->
                  <a href="transaksi_action.php?action=hapus&id=<?= (int)$row['id'] ?>"
                     onclick="return confirm('Yakin ingin menghapus transaksi ini?')"
                     class="inline-flex items-center justify-center w-8 h-8 rounded-md hover:bg-gray-100 text-red-600"
                     title="Hapus">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m5-4v4" />
                    </svg>
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="p-8 text-center text-gray-500">
                <div class="flex flex-col items-center">
                  <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-width="2" d="M9 17v2H5a2 2 0 01-2-2V7a2 2 0 012-2h4v2H5v10h4zm10 0V7h-4V5h4a2 2 0 012 2v10a2 2 0 01-2 2h-4v-2h4z"/>
                  </svg>
                  <p class="mt-2">Data tidak ditemukan. Coba ubah kata kunci atau filter.</p>
                </div>
              </td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($total_pages > 1): ?>
        <div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between">
          <div class="text-sm text-gray-600">
            Menampilkan <strong><?= number_format(min($total_rows, $offset + 1)) ?></strong> -
            <strong><?= number_format(min($total_rows, $offset + $per_page)) ?></strong>
            dari <strong><?= number_format($total_rows) ?></strong>
          </div>
          <div class="flex items-center gap-1">
            <?php
              // build query string keeper
              $qs = $_GET; unset($qs['page']); // keep others
              $base = 'transaksi_data.php?' . http_build_query($qs);
              $mk = function($p) use ($base){ return $base . ($base ? '&' : '') . 'page=' . $p; };
            ?>
            <a href="<?= $mk(max(1, $page-1)) ?>" class="px-3 py-1.5 border rounded-md bg-white hover:bg-gray-50 <?= $page==1?'pointer-events-none opacity-50':'' ?>">Prev</a>
            <?php
              // simple window
              $start = max(1, $page-2);
              $end   = min($total_pages, $page+2);
              for ($i=$start; $i<=$end; $i++):
            ?>
              <a href="<?= $mk($i) ?>" class="px-3 py-1.5 border rounded-md <?= $i==$page?'bg-djp-kuning text-black font-semibold':'bg-white hover:bg-gray-50' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <a href="<?= $mk(min($total_pages, $page+1)) ?>" class="px-3 py-1.5 border rounded-md bg-white hover:bg-gray-50 <?= $page==$total_pages?'pointer-events-none opacity-50':'' ?>">Next</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<!-- MODAL: Detail Uraian -->
<div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-lg">
    <div class="p-4 border-b flex justify-between items-center">
      <h3 class="text-xl font-bold">Detail Uraian Transaksi</h3>
      <button onclick="closeDetailModal()" class="text-gray-500 hover:text-gray-800">&times;</button>
    </div>
    <div class="p-6">
      <p id="detailUraianText" class="text-gray-700 whitespace-pre-wrap"></p>
    </div>
  </div>
</div>

<!-- MODAL: Edit Klasifikasi -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
    <div class="p-4 border-b flex justify-between items-center">
      <h3 class="text-lg font-semibold">Edit Klasifikasi Pajak</h3>
      <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-800">&times;</button>
    </div>
    <form action="transaksi_action.php" method="POST" class="p-6 space-y-4">
      <input type="hidden" name="action" value="update_klasifikasi">
      <input type="hidden" name="id" id="transaksi_id">
      <div>
        <label for="klasifikasi_pajak" class="block text-sm font-medium text-gray-700 mb-1">Klasifikasi</label>
        <select name="klasifikasi_pajak" id="klasifikasi_pajak"
                class="w-full p-2.5 border border-gray-300 rounded-md focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40">
          <option value="PPN">PPN</option>
          <option value="PPh">PPh</option>
          <option value="Pajak Daerah">Pajak Daerah</option>
          <option value="Manual">Manual</option>
          <option value="Gagal">Gagal</option>
          <option value="Lainnya">Lainnya</option>
        </select>
      </div>
      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-md border bg-white hover:bg-gray-50">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-md bg-djp-kuning hover:bg-yellow-400 text-black font-semibold">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
  // ---------- Modal Detail ----------
  const detailModal = document.getElementById('detailModal');
  const detailUraianText = document.getElementById('detailUraianText');
  function openDetailModal(uraianLengkap) {
    detailUraianText.textContent = uraianLengkap;
    detailModal.classList.remove('hidden');
  }
  function closeDetailModal() { detailModal.classList.add('hidden'); }

  // ---------- Modal Edit ----------
  const editModal = document.getElementById('editModal');
  const transaksiIdField = document.getElementById('transaksi_id');
  const klasifikasiPajakField = document.getElementById('klasifikasi_pajak');
  function openEditModal(id, currentKlasifikasi) {
    transaksiIdField.value = id;
    // pilih option yang cocok bila ada
    Array.from(klasifikasiPajakField.options).forEach(opt => {
      opt.selected = (opt.value.toLowerCase() === (currentKlasifikasi||'').toLowerCase());
    });
    editModal.classList.remove('hidden');
  }
  function closeEditModal() { editModal.classList.add('hidden'); }

  // Tutup modal ketika klik backdrop
  window.addEventListener('click', (e) => {
    if (e.target === detailModal) closeDetailModal();
    if (e.target === editModal) closeEditModal();
  });
</script>

<?php require_once '../templates/footer.php'; ?>
