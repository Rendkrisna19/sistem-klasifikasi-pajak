<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }

$title = "Impor Data dari Excel";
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
            <li class="text-gray-700 font-medium">Impor Excel</li>
          </ol>
        </nav>
        <h1 class="mt-2 text-2xl md:text-3xl font-bold text-gray-800">Impor Transaksi dari Excel</h1>
        <p class="text-gray-600 mt-1">Unggah file .xlsx dengan kolom: <strong>Tanggal</strong>, <strong>Uraian</strong>, <strong>Nama Rekanan</strong>, <strong>Nilai Transaksi</strong>.</p>
      </div>
      <!-- Tombol unduh template (opsional: arahkan ke file template-mu) -->
      <a href="template_impor.xlsx" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-white border hover:bg-gray-50">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/></svg>
        Unduh Contoh
      </a>
    </div>
  </div>

  <div class="p-6 md:p-8">
    <div class="max-w-3xl mx-auto">
      <!-- Alert sukses -->
      <div id="success-alert" class="hidden rounded-xl border border-green-200 bg-green-50 p-4 mb-6">
        <div class="flex items-start gap-3">
          <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          <div class="text-sm">
            <p id="success-message" class="font-semibold text-green-800"></p>
            <div id="success-summary" class="mt-2 text-green-700"></div>
            <p id="countdown-message" class="text-xs mt-2 text-green-700"></p>
          </div>
        </div>
      </div>

      <!-- Alert error -->
      <div id="error-alert" class="hidden rounded-xl border border-red-200 bg-red-50 p-4 mb-6">
        <div class="flex items-start gap-3">
          <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-width="2" d="M12 9v2m0 4h.01M4.93 4.93l14.14 14.14"/>
          </svg>
          <div class="text-sm">
            <p id="error-message" class="font-semibold text-red-800">Terjadi kesalahan saat impor.</p>
            <ul id="error-list" class="mt-2 list-disc list-inside text-red-700"></ul>
            <div class="mt-3">
              <button id="retry-btn" class="px-3 py-1.5 rounded-md border bg-white hover:bg-gray-50">Coba Lagi</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Container form -->
      <div id="import-container" class="bg-white border rounded-2xl shadow-sm overflow-hidden">
        <!-- Tips -->
        <div class="px-6 py-4 border-b bg-yellow-50/60">
          <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 6a9 9 0 100 18 9 9 0 000-18z"/>
            </svg>
            <div class="text-sm text-yellow-800">
              <p>Pastikan format tanggal valid (YYYY-MM-DD atau DD/MM/YYYY) dan nilai berisi angka rupiah tanpa pemisah.</p>
            </div>
          </div>
        </div>

        <!-- Form -->
        <form id="import-form" action="impor_action.php" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
          <!-- Dropzone -->
          <label for="file_excel" id="dropzone"
                 class="flex flex-col items-center justify-center gap-2 w-full p-8 text-center border-2 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-width="2" d="M7 16V8m0 0l-3 3m3-3l3 3M17 8v8m0 0l-3-3m3 3l3-3M3 20h18"/>
            </svg>
            <div class="text-sm text-gray-700"><span class="font-semibold">Klik untuk pilih file</span> atau seret & lepas di sini</div>
            <div class="text-xs text-gray-500">Hanya .xlsx &middot; Maks 5 MB</div>
            <input type="file" name="file_excel" id="file_excel" required accept=".xlsx" class="hidden">
          </label>

          <!-- Info file terpilih -->
          <div id="file-info" class="mt-4 hidden text-sm text-gray-700 bg-gray-50 border rounded-md px-3 py-2"></div>

          <!-- Footer form -->
          <div class="mt-6 flex items-center justify-end gap-3">
            <button type="button" id="btn-reset" class="px-4 py-2 rounded-md border bg-white hover:bg-gray-50">Reset</button>
            <button type="submit" id="btn-submit" class="px-5 py-2.5 font-semibold text-black bg-djp-kuning rounded-md hover:bg-yellow-400 shadow-sm">
              Mulai Proses Impor
            </button>
          </div>
        </form>
      </div>

      <!-- Loading -->
      <div id="loading-indicator" class="hidden text-center bg-white border rounded-2xl shadow-sm p-8 mt-6">
        <svg class="animate-spin h-10 w-10 text-djp-kuning mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <h3 class="mt-4 text-lg font-bold text-gray-800">Memproses file Anda…</h3>
        <p class="text-gray-500">Jangan tutup halaman ini.</p>

        <!-- Progress bar semu (UX feedback) -->
        <div class="mt-5 w-full max-w-md mx-auto">
          <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
            <div id="progress-bar" class="h-2 bg-djp-kuning" style="width:0%"></div>
          </div>
          <p id="progress-label" class="mt-2 text-xs text-gray-500">0%</p>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
(function(){
  const form = document.getElementById('import-form');
  const dropzone = document.getElementById('dropzone');
  const fileInput = document.getElementById('file_excel');
  const fileInfo = document.getElementById('file-info');
  const btnSubmit = document.getElementById('btn-submit');
  const btnReset = document.getElementById('btn-reset');

  const importContainer = document.getElementById('import-container');
  const loading = document.getElementById('loading-indicator');
  const progressBar = document.getElementById('progress-bar');
  const progressLabel = document.getElementById('progress-label');

  const successAlert = document.getElementById('success-alert');
  const successMsg = document.getElementById('success-message');
  const successSummary = document.getElementById('success-summary');
  const countdownMsg = document.getElementById('countdown-message');

  const errorAlert = document.getElementById('error-alert');
  const errorMsg = document.getElementById('error-message');
  const errorList = document.getElementById('error-list');
  const retryBtn = document.getElementById('retry-btn');

  // Helper tampil/sembunyi
  const show = el => el.classList.remove('hidden');
  const hide = el => el.classList.add('hidden');

  // Validasi file
  function validateFile(file) {
    if (!file) return { ok:false, reason:'Belum memilih file.' };
    const ext = file.name.split('.').pop().toLowerCase();
    if (ext !== 'xlsx') return { ok:false, reason:'Format harus .xlsx' };
    const maxBytes = 5 * 1024 * 1024; // 5 MB
    if (file.size > maxBytes) return { ok:false, reason:'Ukuran file maks 5 MB.' };
    return { ok:true };
  }

  // Drag & drop
  ;['dragenter','dragover'].forEach(evt => {
    dropzone.addEventListener(evt, (e)=>{ e.preventDefault(); e.stopPropagation(); dropzone.classList.add('ring-2','ring-djp-kuning'); });
  });
  ;['dragleave','drop'].forEach(evt => {
    dropzone.addEventListener(evt, (e)=>{ e.preventDefault(); e.stopPropagation(); dropzone.classList.remove('ring-2','ring-djp-kuning'); });
  });
  dropzone.addEventListener('drop', (e)=>{
    const file = e.dataTransfer.files?.[0];
    if (file) {
      fileInput.files = e.dataTransfer.files;
      onFileSelected(file);
    }
  });
  fileInput.addEventListener('change', ()=> {
    const file = fileInput.files?.[0];
    if (file) onFileSelected(file);
  });

  function onFileSelected(file){
    const v = validateFile(file);
    if (!v.ok) {
      fileInfo.textContent = '❌ ' + v.reason;
      show(fileInfo);
      btnSubmit.disabled = true;
      btnSubmit.classList.add('opacity-60','pointer-events-none');
      return;
    }
    const sizeMB = (file.size/1024/1024).toFixed(2);
    fileInfo.textContent = `File: ${file.name} — ${sizeMB} MB`;
    show(fileInfo);
    btnSubmit.disabled = false;
    btnSubmit.classList.remove('opacity-60','pointer-events-none');
  }

  btnReset.addEventListener('click', ()=>{
    form.reset();
    hide(fileInfo);
    btnSubmit.disabled = false;
    btnSubmit.classList.remove('opacity-60','pointer-events-none');
  });

  // Submit AJAX
  form.addEventListener('submit', function(e){
    e.preventDefault();
    const file = fileInput.files?.[0];
    const v = validateFile(file);
    if (!v.ok) {
      alert(v.reason);
      return;
    }

    // UI: show loading
    hide(successAlert); hide(errorAlert);
    hide(importContainer); show(loading);
    btnSubmit.disabled = true;

    // Progress semu (UX)
    let p = 0;
    progressBar.style.width = '0%';
    progressLabel.textContent = '0%';
    const tick = setInterval(()=>{
      p = Math.min(95, p + Math.floor(Math.random()*8)+2);
      progressBar.style.width = p + '%';
      progressLabel.textContent = p + '%';
    }, 300);

    const formData = new FormData(form);
    fetch('impor_action.php', { method:'POST', body: formData })
      .then(async (res) => {
        // Bisa JSON atau error html/plain
        const text = await res.text();
        let data;
        try { data = JSON.parse(text); }
        catch { throw new Error(text || 'Response bukan JSON'); }
        if (!res.ok) { throw new Error(data.message || 'Gagal memproses'); }
        return data;
      })
      .then((data)=>{
        clearInterval(tick);
        progressBar.style.width = '100%';
        progressLabel.textContent = '100%';

        hide(loading);
        show(successAlert);

        successMsg.innerHTML = data.message || 'Impor selesai.';
        // ringkasan (opsional)
        const imported = (typeof data.imported !== 'undefined') ? data.imported : null;
        const skipped  = (typeof data.skipped  !== 'undefined') ? data.skipped  : null;
        const errs     = Array.isArray(data.errors) ? data.errors : [];

        let sumHTML = '';
        if (imported !== null || skipped !== null) {
          sumHTML += `<div class="mt-1 rounded-md bg-white border px-3 py-2"><div class="text-xs text-gray-600">Ringkasan:</div>`;
          sumHTML += `<div class="mt-1 text-sm"><span class="font-semibold text-gray-800">${imported ?? 0}</span> baris berhasil`;
          if (skipped !== null) sumHTML += `, <span class="font-semibold text-gray-800">${skipped}</span> dilewati`;
          sumHTML += `.</div></div>`;
        }
        if (errs.length) {
          sumHTML += `<div class="mt-3 text-xs text-red-700">Beberapa baris bermasalah:</div><ul class="mt-1 list-disc list-inside text-xs text-red-700">`;
          errs.slice(0,5).forEach(e => { sumHTML += `<li>${e}</li>`; });
          if (errs.length > 5) sumHTML += `<li>dan ${errs.length-5} error lainnya…</li>`;
          sumHTML += `</ul>`;
        }
        successSummary.innerHTML = sumHTML;

        // countdown
        let countdown = 3;
        countdownMsg.textContent = `Mengalihkan ke Data Transaksi dalam ${countdown}…`;
        const interval = setInterval(()=>{
          countdown--;
          countdownMsg.textContent = `Mengalihkan ke Data Transaksi dalam ${countdown}…`;
          if (countdown <= 0) {
            clearInterval(interval);
            window.location.href = 'transaksi_data.php';
          }
        }, 1000);
      })
      .catch((err)=>{
        clearInterval(tick);
        hide(loading);
        show(importContainer);
        show(errorAlert);
        errorMsg.textContent = 'Impor gagal.';
        errorList.innerHTML = '';
        const li = document.createElement('li');
        li.textContent = (err && err.message) ? err.message : 'Tidak diketahui.';
        errorList.appendChild(li);
      })
      .finally(()=>{
        btnSubmit.disabled = false;
      });
  });

  // Retry
  retryBtn.addEventListener('click', ()=>{
    hide(errorAlert);
    show(importContainer);
  });
})();
</script>

<?php
require_once '../templates/footer.php';
?>
