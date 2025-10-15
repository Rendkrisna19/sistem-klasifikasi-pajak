<?php
// pages/transaksi_baru.php
require_once '../config.php';
// session_start();

// ===== Auth guard =====
if (!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }

// ===== CSRF token =====
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$CSRF = $_SESSION['csrf_token'];

// ===== Dropdown data =====
$rekanan_result  = mysqli_query($koneksi, "SELECT id, nama_perusahaan FROM rekanan ORDER BY nama_perusahaan");
$kategori_result = mysqli_query($koneksi, "SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori");

// ===== Helpers “old” value (agar isi tak hilang bila error) =====
function old($key, $default=''){
  if (isset($_SESSION['old'][$key])) return htmlspecialchars($_SESSION['old'][$key], ENT_QUOTES, 'UTF-8');
  return htmlspecialchars($default, ENT_QUOTES, 'UTF-8');
}

$title = "Input Transaksi Baru";
require_once '../templates/header.php';
require_once '../templates/sidebar.php';
?>

<main class="flex-1 overflow-y-auto bg-gray-50">
  <!-- Header -->
  <div class="bg-white border-b">
    <div class="px-6 py-4">
      <nav class="text-sm text-gray-500" aria-label="Breadcrumb">
        <ol class="flex items-center gap-2">
          <li><a href="dashboard.php" class="hover:text-gray-700">Dashboard</a></li>
          <li class="opacity-60">/</li>
          <li class="text-gray-700 font-medium">Input Transaksi</li>
        </ol>
      </nav>
      <h1 class="mt-2 text-2xl md:text-3xl font-bold text-gray-900">Input Transaksi Baru</h1>
      <p class="text-gray-600 mt-1">Isi detail transaksi. Kolom bertanda <span class="text-red-600">*</span> wajib diisi.</p>
    </div>
  </div>

  <!-- Content -->
  <div class="p-6 md:p-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

      <!-- FORM -->
      <div class="lg:col-span-2">
        <?php if (!empty($_SESSION['success_message'])): ?>
          <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 border border-green-200 rounded-lg" role="alert">
            <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['error_message'])): ?>
          <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 border border-red-200 rounded-lg" role="alert">
            <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
          </div>
        <?php endif; ?>

        <form action="transaksi_action.php" method="POST" enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow-sm border p-6 md:p-8 space-y-8">

          <input type="hidden" name="csrf_token" value="<?= $CSRF ?>">

          <!-- 2-col grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tanggal -->
            <div>
              <label for="tanggal_transaksi" class="block text-sm font-semibold text-gray-800">Tanggal Transaksi <span class="text-red-600">*</span></label>
              <div class="relative mt-1">
                <input
                  type="date" name="tanggal_transaksi" id="tanggal_transaksi" required
                  value="<?= old('tanggal_transaksi', date('Y-m-d')) ?>"
                  class="peer w-full rounded-lg border border-gray-300/90 bg-white px-3 py-2.5
                         outline-none ring-0 focus:border-yellow-400 focus:outline-yellow-400
                         hover:border-gray-400 transition"
                />
                <!-- subtle input stroke glow on focus -->
                <span class="pointer-events-none absolute inset-0 rounded-lg ring-0 peer-focus:ring-2 peer-focus:ring-yellow-300/70 transition"></span>
              </div>
              <p class="mt-1 text-xs text-gray-500">Default hari ini, bisa diubah.</p>
            </div>

            <!-- Rekanan -->
            <div>
              <label for="rekanan_id" class="block text-sm font-semibold text-gray-800">Rekanan <span class="text-red-600">*</span></label>
              <div class="relative mt-1">
                <select
                  name="rekanan_id" id="rekanan_id" required
                  class="peer w-full rounded-lg border border-gray-300/90 bg-white px-3 py-2.5
                         outline-none focus:border-yellow-400 focus:outline-yellow-400
                         hover:border-gray-400 transition"
                >
                  <option value="">-- Pilih Rekanan --</option>
                  <?php
                  $oldRekanan = old('rekanan_id');
                  while($row = mysqli_fetch_assoc($rekanan_result)): ?>
                    <option value="<?= (int)$row['id'] ?>" <?= ($oldRekanan===$row['id'] || $oldRekanan==(string)$row['id'])?'selected':'' ?>>
                      <?= htmlspecialchars($row['nama_perusahaan'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                  <?php endwhile; ?>
                </select>
                <span class="pointer-events-none absolute inset-0 rounded-lg peer-focus:ring-2 peer-focus:ring-yellow-300/70 transition"></span>
              </div>
              <p class="mt-1 text-xs text-gray-500">Tambah rekanan di menu <em>Master &raquo; Rekanan</em> bila belum tersedia.</p>
            </div>

            <!-- Kategori -->
            <div>
              <label for="kategori_id" class="block text-sm font-semibold text-gray-800">Kategori Transaksi <span class="text-red-600">*</span></label>
              <div class="relative mt-1">
                <select
                  name="kategori_id" id="kategori_id" required
                  class="peer w-full rounded-lg border border-gray-300/90 bg-white px-3 py-2.5
                         outline-none focus:border-yellow-400 focus:outline-yellow-400
                         hover:border-gray-400 transition"
                >
                  <option value="">-- Pilih Kategori --</option>
                  <?php
                  $oldKategori = old('kategori_id');
                  while($row = mysqli_fetch_assoc($kategori_result)): ?>
                    <option value="<?= (int)$row['id'] ?>" <?= ($oldKategori===$row['id'] || $oldKategori==(string)$row['id'])?'selected':'' ?>>
                      <?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                  <?php endwhile; ?>
                </select>
                <span class="pointer-events-none absolute inset-0 rounded-lg peer-focus:ring-2 peer-focus:ring-yellow-300/70 transition"></span>
              </div>
              <p class="mt-1 text-xs text-gray-500">Untuk pengelompokan laporan.</p>
            </div>

            <!-- Nilai -->
            <div>
              <label for="nilai_transaksi" class="block text-sm font-semibold text-gray-800">Nilai Transaksi (Rp) <span class="text-red-600">*</span></label>
              <div class="relative mt-1">
                <input
                  type="number" inputmode="numeric" min="0" step="1" max="999999999999999999"
                  name="nilai_transaksi" id="nilai_transaksi" required
                  value="<?= old('nilai_transaksi') ?>"
                  placeholder="Contoh: 500000"
                  class="peer w-full rounded-lg border border-gray-300/90 bg-white pr-28 px-3 py-2.5
                         outline-none focus:border-yellow-400 focus:outline-yellow-400
                         hover:border-gray-400 transition"
                />
                <span class="pointer-events-none absolute inset-0 rounded-lg peer-focus:ring-2 peer-focus:ring-yellow-300/70 transition"></span>
                <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                  <span id="nilai_preview"
                        class="text-xs md:text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-md px-2 py-1">
                        Rp 0
                  </span>
                </div>
              </div>
              <p class="mt-1 text-xs text-gray-500">Ketik angka tanpa titik/koma. Pratinjau Rupiah muncul di kanan.</p>
            </div>
          </div>

          <!-- Uraian -->
          <div>
            <label for="uraian" class="block text-sm font-semibold text-gray-800">Uraian / Deskripsi <span class="text-red-600">*</span></label>
            <div class="relative mt-1">
              <textarea
                name="uraian" id="uraian" rows="4" maxlength="2000" required
                placeholder="Contoh: Belanja ATK bulan Agustus"
                class="peer w-full rounded-lg border border-gray-300/90 bg-white px-3 py-2.5
                       outline-none focus:border-yellow-400 focus:outline-yellow-400
                       hover:border-gray-400 transition resize-y"
              ><?= old('uraian') ?></textarea>
              <span class="pointer-events-none absolute inset-0 rounded-lg peer-focus:ring-2 peer-focus:ring-yellow-300/70 transition"></span>
            </div>
            <div class="flex items-center justify-between mt-1">
              <p class="text-xs text-gray-500">Tulis ringkas, jelas, dan mudah dipahami.</p>
              <p class="text-xs text-gray-400"><span id="uraian_len">0</span>/2000</p>
            </div>
          </div>

          <!-- Upload -->
          <div>
            <label for="bukti_transaksi" class="block text-sm font-semibold text-gray-800">Upload Bukti (Nota/Faktur)</label>

            <label id="dropzone"
              class="mt-1 flex flex-col items-center justify-center w-full border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition group">
              <div class="flex flex-col items-center justify-center py-8 px-4 text-center">
                <svg class="w-10 h-10 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16v-8m0 0l-3 3m3-3l3 3M3 20h18"/>
                </svg>
                <p class="text-sm text-gray-700">
                  <span class="font-semibold">Klik untuk pilih file</span> atau seret ke sini
                </p>
                <p class="text-xs text-gray-500 mt-1">PNG, JPG, PDF &middot; maks 5 MB</p>
                <p id="file_info" class="text-xs text-gray-600 mt-2 hidden"></p>
              </div>
              <input id="bukti_transaksi" name="bukti_transaksi" type="file" class="hidden" accept=".png,.jpg,.jpeg,.pdf" />
            </label>
          </div>

          <!-- Actions -->
          <div class="flex items-center justify-between pt-2">
            <div class="flex items-center gap-3 text-xs text-gray-600">
              <span class="inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
                Gunakan kategori yang tepat agar laporan rapi
              </span>
            </div>
            <div class="flex items-center gap-3">
              <button type="reset"
                class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                Reset
              </button>
              <button type="submit"
                class="px-5 py-2.5 font-semibold text-black rounded-md shadow-sm
                       bg-yellow-300 hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-300">
                Simpan Transaksi
              </button>
            </div>
          </div>
        </form>
      </div>

      <!-- SIDE PANEL -->
      <aside class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border p-6">
          <h3 class="font-semibold text-gray-900">Ringkasan Input</h3>
          <dl class="mt-4 space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Tanggal</dt><dd id="sum_tanggal" class="font-medium text-gray-900">-</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Rekanan</dt><dd id="sum_rekanan" class="font-medium text-gray-900">-</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Kategori</dt><dd id="sum_kategori" class="font-medium text-gray-900">-</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Nilai</dt><dd id="sum_nilai" class="font-semibold text-gray-900">Rp 0</dd></div>
          </dl>
          <p class="mt-4 text-xs text-gray-500">Ringkasan otomatis mengikuti isian.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border p-6">
          <h3 class="font-semibold text-gray-900">Tips Pengisian</h3>
          <ul class="mt-3 list-disc list-inside text-sm text-gray-700 space-y-1">
            <li>Konsisten penamaan uraian, misal: <em>“Belanja ATK Agustus”</em>.</li>
            <li>Pastikan tanggal sesuai nota.</li>
            <li>Upload bukti memudahkan verifikasi.</li>
          </ul>
        </div>
      </aside>
    </div>
  </div>
</main>

<!-- Interaksi ringan -->
<script>
  // ===== Rupiah preview =====
  const elNilai    = document.getElementById('nilai_transaksi');
  const elPreview  = document.getElementById('nilai_preview');
  const fmt = (n) => 'Rp ' + (Number(n||0)).toLocaleString('id-ID', {maximumFractionDigits:0});
  function syncNilai(){
    if (elPreview) elPreview.textContent = fmt(elNilai.value);
    const sum = document.getElementById('sum_nilai'); if (sum) sum.textContent = fmt(elNilai.value);
  }
  if (elNilai){ elNilai.addEventListener('input', syncNilai); syncNilai(); }

  // ===== Uraian counter =====
  const elUraian = document.getElementById('uraian');
  const elUraianLen = document.getElementById('uraian_len');
  if (elUraian && elUraianLen){
    const count = () => elUraianLen.textContent = elUraian.value.length;
    elUraian.addEventListener('input', count); count();
  }

  // ===== File info + drag highlight =====
  const elFile = document.getElementById('bukti_transaksi');
  const elFileInfo = document.getElementById('file_info');
  const dropzone = document.getElementById('dropzone');

  function showFileInfo(f){
    const mb = (f.size/1024/1024).toFixed(2);
    elFileInfo.classList.remove('hidden');
    elFileInfo.textContent = `${f.name} — ${mb} MB`;
  }

  function validateFile(f){
    const okTypes = ['image/png','image/jpeg','application/pdf'];
    if (!okTypes.includes(f.type)) { alert('Tipe file harus PNG, JPG, atau PDF.'); return false; }
    if (f.size > 5*1024*1024)     { alert('Ukuran file maksimal 5 MB.'); return false; }
    return true;
  }

  if (elFile && elFileInfo){
    elFile.addEventListener('change', () => {
      if (elFile.files && elFile.files[0]) {
        const f = elFile.files[0];
        if (!validateFile(f)) { elFile.value=''; elFileInfo.classList.add('hidden'); elFileInfo.textContent=''; return; }
        showFileInfo(f);
      } else {
        elFileInfo.classList.add('hidden'); elFileInfo.textContent='';
      }
    });
  }

  if (dropzone && elFile){
    ['dragenter','dragover'].forEach(evt =>
      dropzone.addEventListener(evt, e => { e.preventDefault(); dropzone.classList.add('ring-2','ring-yellow-300'); })
    );
    ['dragleave','drop'].forEach(evt =>
      dropzone.addEventListener(evt, e => { e.preventDefault(); dropzone.classList.remove('ring-2','ring-yellow-300'); })
    );
    dropzone.addEventListener('drop', e => {
      const files = e.dataTransfer.files;
      if (files && files[0]){
        if (!validateFile(files[0])) return;
        elFile.files = files;
        showFileInfo(files[0]);
      }
    });
  }

  // ===== Ringkasan dinamis =====
  const setSum = (id, val) => { const t=document.getElementById(id); if(t) t.textContent = val || '-'; };
  const elTanggal  = document.getElementById('tanggal_transaksi');
  const elRekanan  = document.getElementById('rekanan_id');
  const elKategori = document.getElementById('kategori_id');

  function syncSum(){
    setSum('sum_tanggal', elTanggal?.value);
    setSum('sum_rekanan', elRekanan?.options[elRekanan.selectedIndex]?.text);
    setSum('sum_kategori', elKategori?.options[elKategori.selectedIndex]?.text);
  }
  elTanggal?.addEventListener('change', syncSum);
  elRekanan?.addEventListener('change', syncSum);
  elKategori?.addEventListener('change', syncSum);
  syncSum();
</script>

<?php
// bersihkan “old” jika ada
unset($_SESSION['old']);
require_once '../templates/footer.php';
?>
