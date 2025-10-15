<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }

// Ambil daftar rekanan untuk dropdown filter
$rekanan_list = mysqli_query($koneksi, "SELECT id, nama_perusahaan FROM rekanan ORDER BY nama_perusahaan ASC");

$title = "Cetak Laporan";
require_once '../templates/header.php';
require_once '../templates/sidebar.php';
?>

<main class="flex-1 overflow-y-auto bg-gray-50">
  <!-- Header / breadcrumb -->
  <div class="bg-white border-b">
    <div class="px-6 py-4 flex items-start md:items-center justify-between gap-4 flex-col md:flex-row">
      <div>
        <nav class="text-sm text-gray-500">
          <ol class="flex items-center gap-2">
            <li><a href="dashboard.php" class="hover:text-gray-700">Dashboard</a></li>
            <li class="opacity-60">/</li>
            <li class="text-gray-700 font-medium">Cetak Laporan</li>
          </ol>
        </nav>
        <h1 class="mt-2 text-2xl md:text-3xl font-bold text-gray-800">Filter Laporan Pajak</h1>
        <p class="text-gray-600 mt-1">Pilih kriteria di bawah untuk menampilkan atau mengekspor laporan.</p>
      </div>
      <div class="hidden md:flex items-center gap-3 text-sm text-gray-500">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md border bg-white">
          <span class="w-2 h-2 rounded-full bg-djp-kuning"></span> Format ekspor: .xlsx
        </div>
      </div>
    </div>
  </div>

  <div class="p-6 md:p-8">
    <div class="max-w-3xl mx-auto">
      <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
        <!-- Title bar -->
        <div class="px-6 py-4 border-b flex items-center gap-3">
          <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-width="2" d="M9 12h6M9 16h6M5 8h14M5 20h14M7 4h10"/>
          </svg>
          <h3 class="text-lg font-semibold text-gray-800">Pilih Kriteria Laporan</h3>
        </div>

        <form action="laporan_hasil.php" method="GET" target="_blank" class="p-6 md:p-8 space-y-8">
          <!-- Rentang Tanggal + Preset -->
          <div>
            <label class="block text-sm font-medium text-gray-700">Rentang Tanggal <span class="text-red-600">*</span></label>
            <div class="mt-2 grid grid-cols-1 md:grid-cols-12 gap-3">
              <div class="md:col-span-5">
                <div class="relative">
                  <input type="date" name="tanggal_mulai" id="tanggal_mulai" required
                         class="w-full border-gray-300 rounded-md shadow-sm pl-10 focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40">
                  <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2v-7H3v7a2 2 0 002 2z"/>
                    </svg>
                  </span>
                </div>
              </div>
              <div class="md:col-span-1 flex items-center justify-center text-gray-500">s/d</div>
              <div class="md:col-span-5">
                <div class="relative">
                  <input type="date" name="tanggal_akhir" id="tanggal_akhir" required
                         class="w-full border-gray-300 rounded-md shadow-sm pl-10 focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40">
                  <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2v-7H3v7a2 2 0 002 2z"/>
                    </svg>
                  </span>
                </div>
              </div>
            </div>

            <!-- Preset chips -->
            <div class="mt-3 flex flex-wrap gap-2">
              <button type="button" data-preset="today" class="preset-btn px-3 py-1.5 rounded-full border bg-white hover:bg-gray-50 text-sm">Hari ini</button>
              <button type="button" data-preset="this-week" class="preset-btn px-3 py-1.5 rounded-full border bg-white hover:bg-gray-50 text-sm">Minggu ini</button>
              <button type="button" data-preset="this-month" class="preset-btn px-3 py-1.5 rounded-full border bg-white hover:bg-gray-50 text-sm">Bulan ini</button>
              <button type="button" data-preset="last-month" class="preset-btn px-3 py-1.5 rounded-full border bg-white hover:bg-gray-50 text-sm">Bulan lalu</button>
              <button type="button" data-preset="ytd" class="preset-btn px-3 py-1.5 rounded-full border bg-white hover:bg-gray-50 text-sm">Year-to-date</button>
            </div>

            <p class="mt-2 text-xs text-gray-500">Gunakan preset di atas untuk pengisian cepat rentang tanggal.</p>
          </div>

          <!-- Rekanan -->
          <div>
            <label for="rekanan_id" class="block text-sm font-medium text-gray-700">Filter Berdasarkan Rekanan (Opsional)</label>
            <div class="mt-1 relative">
              <select name="rekanan_id" id="rekanan_id"
                      class="w-full border-gray-300 rounded-md shadow-sm pl-10 focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40">
                <option value="">-- Semua Rekanan --</option>
                <?php while($r = mysqli_fetch_assoc($rekanan_list)): ?>
                  <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nama_perusahaan']) ?></option>
                <?php endwhile; ?>
              </select>
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-width="2" d="M16 11V7a4 4 0 10-8 0v4M5 11h14v8a2 2 0 01-2 2H7a2 2 0 01-2-2v-8z"/>
                </svg>
              </span>
            </div>
            <p class="mt-2 text-xs text-gray-500">Kosongkan untuk seluruh rekanan.</p>
          </div>

          <!-- Jenis Pajak -->
          <div>
            <label for="jenis_pajak" class="block text-sm font-medium text-gray-700">Filter Jenis Pajak (Opsional)</label>
            <div class="mt-1 relative">
              <select name="jenis_pajak" id="jenis_pajak"
                      class="w-full border-gray-300 rounded-md shadow-sm pl-10 focus:border-djp-kuning focus:ring focus:ring-djp-kuning/40">
                <option value="">-- Semua Jenis Pajak --</option>
                <option value="PPN">Hanya PPN</option>
                <option value="PPh">Hanya PPh</option>
                <option value="Pajak Daerah">Hanya Pajak Daerah</option>
              </select>
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-width="2" d="M9 17v-2a4 4 0 118 0v2M7 9h10M5 9h.01M19 9h.01"/>
                </svg>
              </span>
            </div>
            <p class="mt-2 text-xs text-gray-500">Pilih salah satu untuk menyaring berdasarkan jenis pajak.</p>
          </div>

          <!-- Actions -->
          <div class="flex flex-col md:flex-row items-stretch md:items-center justify-end gap-3 pt-2">
            <button type="submit" name="action" value="tampilkan"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-700 shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="2" d="M15 10l4.553 2.276A2 2 0 0121 14.105V15a2 2 0 01-2 2h-4M3 7h12m-9 4h9M3 15h6"/>
              </svg>
              Tampilkan Laporan
            </button>

            <button type="submit" name="action" value="excel"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 font-semibold text-black bg-djp-kuning rounded-md hover:bg-yellow-400 shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Export ke Excel
            </button>
          </div>
        </form>
      </div>

      <!-- Tips box -->
      <div class="mt-6 bg-white border rounded-2xl shadow-sm p-5">
        <h4 class="text-sm font-semibold text-gray-800">Tips</h4>
        <ul class="mt-2 text-sm text-gray-600 list-disc list-inside space-y-1">
          <li>Gunakan rentang tanggal sempit untuk mempercepat proses cetak.</li>
          <li>Jika data rekanan banyak, gunakan filter rekanan agar laporan lebih fokus.</li>
          <li>Ekspor Excel cocok untuk pengolahan lebih lanjut atau arsip.</li>
        </ul>
      </div>
    </div>
  </div>
</main>

<!-- Preset rentang tanggal (frontend saja) -->
<script>
(function(){
  const btns = document.querySelectorAll('.preset-btn');
  const start = document.getElementById('tanggal_mulai');
  const end = document.getElementById('tanggal_akhir');

  const toISO = (d) => d.toISOString().slice(0,10);
  const addDays = (d, n) => { const x = new Date(d); x.setDate(x.getDate()+n); return x; };
  const firstOfMonth = (d) => new Date(d.getFullYear(), d.getMonth(), 1);
  const lastOfMonth  = (d) => new Date(d.getFullYear(), d.getMonth()+1, 0);
  const startOfWeek  = (d) => { const x = new Date(d); const day = x.getDay(); const diff = (day===0?6:day-1); x.setDate(x.getDate()-diff); return x; }; // Senin
  const endOfWeek    = (d) => addDays(startOfWeek(d), 6);

  btns.forEach(b=>{
    b.addEventListener('click', ()=>{
      const now = new Date();
      let s, e;
      switch(b.dataset.preset){
        case 'today':
          s = e = now; break;
        case 'this-week':
          s = startOfWeek(now); e = endOfWeek(now); break;
        case 'this-month':
          s = firstOfMonth(now); e = lastOfMonth(now); break;
        case 'last-month':
          const prev = new Date(now.getFullYear(), now.getMonth()-1, 1);
          s = firstOfMonth(prev); e = lastOfMonth(prev); break;
        case 'ytd':
          s = new Date(now.getFullYear(), 0, 1); e = now; break;
      }
      start.value = toISO(s);
      end.value   = toISO(e);
    });
  });
})();
</script>

<?php
require_once '../templates/footer.php';
?>
