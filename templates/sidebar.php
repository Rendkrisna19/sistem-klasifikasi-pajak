<?php
// Tentukan halaman aktif untuk memberikan style pada menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar w-64 bg-slate-900 text-slate-100 shadow-lg flex-shrink-0 flex flex-col min-h-[calc(100vh-56px)]">
  <!-- Brand -->
  <div class="p-4 border-b border-slate-800">
    <img src="../<?= htmlspecialchars($PENGATURAN['path_logo']) ?>" alt="Logo"
         class="logo-img w-12 h-12 object-contain mx-auto mb-2">
    <h2 class="logo-text text-base font-semibold text-center text-white/90 truncate">
      <?= htmlspecialchars($PENGATURAN['nama_sistem']) ?>
    </h2>
  </div>

  <!-- Nav -->
  <nav class="mt-3 flex-1 px-2 space-y-1">
    <?php
      function itemClass($isActive) {
        if ($isActive) {
          // aktif: kontras jelas + aksen kuning
          return 'bg-slate-800/70 text-white border-l-4 border-djp-kuning';
        }
        return 'text-slate-300 hover:text-white hover:bg-slate-800/60';
      }
    ?>

    <a href="dashboard.php"
       class="group flex items-center gap-3 px-3 py-2 rounded-md transition <?= itemClass($current_page == 'dashboard.php') ?>">
      <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
      </svg>
      <span class="nav-label text-sm font-medium">Dashboard</span>
    </a>

    <div class="px-3 pt-4">
      <span class="nav-label text-[11px] tracking-wide font-semibold text-slate-400 uppercase">Transaksi</span>
    </div>

    <a href="transaksi_input.php"
       class="group flex items-center gap-3 px-3 py-2 rounded-md transition <?= itemClass($current_page == 'transaksi_input.php') ?>">
      <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <span class="nav-label text-sm font-medium">Input Transaksi</span>
    </a>

    <a href="transaksi_data.php"
       class="group flex items-center gap-3 px-3 py-2 rounded-md transition <?= itemClass($current_page == 'transaksi_data.php') ?>">
      <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
      </svg>
      <span class="nav-label text-sm font-medium">Data Transaksi</span>
    </a>

    <div class="px-3 pt-4">
      <span class="nav-label text-[11px] tracking-wide font-semibold text-slate-400 uppercase">Laporan & Data</span>
    </div>

    <a href="impor_excel.php"
       class="group flex items-center gap-3 px-3 py-2 rounded-md transition <?= itemClass($current_page == 'impor_excel.php') ?>">
      <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
      </svg>
      <span class="nav-label text-sm font-medium">Impor Excel</span>
    </a>

    <a href="laporan.php"
       class="group flex items-center gap-3 px-3 py-2 rounded-md transition <?= itemClass($current_page == 'laporan.php') ?>">
      <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
      </svg>
      <span class="nav-label text-sm font-medium">Cetak Laporan</span>
    </a>

    <div class="px-3 pt-4">
      <span class="nav-label text-[11px] tracking-wide font-semibold text-slate-400 uppercase">Master Data</span>
    </div>

    <a href="rekanan.php"
       class="group flex items-center gap-3 px-3 py-2 rounded-md transition <?= itemClass($current_page == 'rekanan.php') ?>">
      <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
      </svg>
      <span class="nav-label text-sm font-medium">Rekanan</span>
    </a>

    <a href="kategori.php"
       class="group flex items-center gap-3 px-3 py-2 rounded-md transition <?= itemClass($current_page == 'kategori.php') ?>">
      <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-5-5A2 2 0 013 12V7a4 4 0 014-4z"/>
      </svg>
      <span class="nav-label text-sm font-medium">Kategori</span>
    </a>

    <a href="pengaturan.php"
       class="group flex items-center gap-3 px-3 py-2 rounded-md transition <?= itemClass($current_page == 'pengaturan.php') ?>">
      <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
      </svg>
      <span class="nav-label text-sm font-medium">Pengaturan</span>
    </a>
  </nav>

  <!-- Logout -->
  <div class="p-3 border-t border-slate-800">
    <a href="auth_logout.php"
       class="group flex items-center gap-3 px-3 py-2 rounded-md text-red-400 hover:text-red-300 hover:bg-red-950/30 transition">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
      </svg>
      <span class="nav-label text-sm font-medium">Logout</span>
    </a>
  </div>
</aside>
