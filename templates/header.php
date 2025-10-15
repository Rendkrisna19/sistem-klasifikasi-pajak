<?php
// Variabel $PENGATURAN sudah tersedia dari file config.php yang dipanggil sebelumnya
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $title ?? 'Sistem Pajak' ?> - <?= htmlspecialchars($PENGATURAN['nama_sistem']) ?></title>
   <link rel="icon" href="../assets/images/logo_1760470543.jpg" type="image/x-icon">
<link rel="shortcut icon" href="../assets/images/logo_1760470543.jpg" type="image/x-icon">

  <!-- Font & Tailwind -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { djp: { kuning: '#FBC02D' } },
          fontFamily: { poppins: ['Poppins','sans-serif'] },
          boxShadow: { header: '0 4px 14px rgba(0,0,0,.08)' }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Poppins', sans-serif; }
    /* Mode collapsed untuk sidebar */
    .sidebar-collapsed .sidebar { width: 80px; }
    .sidebar-collapsed .sidebar .nav-label { display: none; }
    .sidebar-collapsed .sidebar .logo-text { display: none; }
    .sidebar-collapsed .sidebar .logo-img { margin-bottom: 0; }
    /* Smooth transition */
    .sidebar { transition: width .2s ease; }
  </style>
</head>
<body class="bg-gray-50 min-h-screen">

<!-- Header / Topbar -->
<header class="sticky top-0 z-40 bg-white shadow-header">
  <div class="max-w-full px-4 sm:px-6 lg:px-8">
    <div class="h-14 flex items-center justify-between">
      <!-- Left: hamburger + brand -->
      <div class="flex items-center gap-3">
        <button id="btnSidebar"
          class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 hover:bg-gray-50 active:scale-95 transition">
          <!-- hamburger -->
          <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>

        <div class="flex items-center gap-3">
          <img src="../<?= htmlspecialchars($PENGATURAN['path_logo']) ?>" alt="Logo"
               class="w-8 h-8 object-contain"/>
          <div class="leading-tight">
            <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($PENGATURAN['nama_sistem']) ?></div>
            <div class="text-xs text-gray-500"><?= $title ?? 'Sistem Pajak' ?></div>
          </div>
        </div>
      </div>

      <!-- Right: actions placeholder (opsional) -->
      <div class="flex items-center gap-2">
        <!-- Contoh badge notifikasi -->
        <button class="relative w-9 h-9 rounded-lg hover:bg-gray-50 border border-gray-200 flex items-center justify-center">
          <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5"/>
          </svg>
          <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center w-4 h-4 text-[10px] rounded-full bg-djp-kuning text-black">3</span>
        </button>
        <!-- Avatar dummy -->
        <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-sm font-semibold">U</div>
      </div>
    </div>
  </div>
</header>

<!-- Layout wrapper -->
<div id="appLayout" class="flex">


<script>
  (function () {
    const root = document.body;
    const KEY = 'sidebar-collapsed';

    // Apply saved state
    if (localStorage.getItem(KEY) === '1') {
      root.classList.add('sidebar-collapsed');
    }

    // Toggle on click
    const btn = document.getElementById('btnSidebar');
    if (btn) {
      btn.addEventListener('click', () => {
        const collapsed = root.classList.toggle('sidebar-collapsed');
        localStorage.setItem(KEY, collapsed ? '1' : '0');
      });
    }
  })();
</script>

