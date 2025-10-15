<?php
// 1) Wajib: konfigurasi & sesi
require_once 'config.php';

// 2) Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
  header('Location: pages/dashboard.php');
  exit();
}

// 3) (Opsional) title halaman kalau mau dipakai di <title>
$title = 'Login';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($title) ?> - <?= htmlspecialchars($PENGATURAN['nama_sistem']) ?></title>

  <!-- Fonts + Tailwind -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="./assets/images/logo_1760470543.jpg" type="image/x-icon">
<link rel="shortcut icon" href="./assets/images/logo_1760470543.jpg" type="image/x-icon">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { djp: { kuning: '#FBC02D' } },
          fontFamily: { poppins: ['Poppins','sans-serif'] },
          boxShadow: { soft: '0 10px 30px rgba(0,0,0,.10)' }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Poppins', sans-serif; }
    .noise{position:absolute;inset:0;background-image:url('https://www.transparenttextures.com/patterns/asfalt-dark.png');opacity:.08;pointer-events:none}
    .glass{backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);background:rgba(255,255,255,.75)}
    .tilt{transform:perspective(1000px) rotateX(0) rotateY(0);transition:transform .25s ease}
    .tilt:hover{transform:perspective(1000px) rotateX(2deg) rotateY(-2deg)}
  </style>
</head>
<body class="min-h-screen bg-gray-50">
  <div class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-yellow-100 via-white to-gray-100"></div>
    <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-djp-kuning/30 blur-3xl"></div>
    <div class="absolute -bottom-24 -right-24 w-[28rem] h-[28rem] rounded-full bg-gray-900/20 blur-3xl"></div>
    <div class="noise"></div>

    <!-- Card -->
    <div class="w-full max-w-6xl tilt">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-0 rounded-3xl shadow-2xl ring-1 ring-black/5 overflow-hidden">

        <!-- Brand panel -->
        <div class="relative hidden md:flex items-center justify-center p-12 bg-gradient-to-br from-djp-kuning to-yellow-300 text-gray-900">
          <div class="absolute inset-0 opacity-20 mix-blend-overlay"
               style="background-image: radial-gradient(80rem 30rem at 20% 10%, rgba(255,255,255,.35), transparent 35%), radial-gradient(35rem 20rem at 90% 90%, rgba(255,255,255,.25), transparent 40%);">
          </div>
          <div class="relative z-10 text-center max-w-md">
            <img class="w-24 h-24 mx-auto mb-5 drop-shadow-lg rounded-xl bg-white/60 p-2"
                 src="<?= htmlspecialchars($PENGATURAN['path_logo']) ?>" alt="Logo Sistem">
            <h1 class="text-3xl font-extrabold leading-tight tracking-tight">
              <?= htmlspecialchars($PENGATURAN['nama_sistem']) ?>
            </h1>
            <p class="mt-3 text-sm/relaxed opacity-90">Dinas Perdagangan dan Perindustrian Kabupaten Bandung</p>

            <div class="mt-8 glass rounded-2xl p-5 shadow-lg ring-1 ring-black/5 text-left">
              <h3 class="font-semibold mb-2">Fitur Unggulan</h3>
              <ul class="space-y-2 text-sm">
                <li class="flex items-start gap-2">
                  <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                  Klasifikasi otomatis PPN & PPh berbasis AI
                </li>
                <li class="flex items-start gap-2">
                  <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                  Dashboard real-time, ringkas, dan informatif
                </li>
                <li class="flex items-start gap-2">
                  <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                  Keamanan sesi & audit trail
                </li>
              </ul>
            </div>

            <p class="mt-6 text-xs opacity-80">© <?= date('Y'); ?> Disperdagin Kab. Bandung — All rights reserved.</p>
          </div>
        </div>

        <!-- Form panel -->
        <div class="relative bg-white">
          <div class="absolute inset-0 pointer-events-none"
               style="background: radial-gradient(600px 200px at 100% 0%, rgba(253,224,71,.15), transparent 60%);"></div>

          <div class="relative p-6 sm:p-10 lg:p-14">
            <div class="mb-8">
              <h2 class="text-3xl font-extrabold tracking-tight text-gray-900">Selamat Datang 👋</h2>
              <p class="text-gray-600 mt-1">Masuk untuk melanjutkan ke dashboard.</p>
            </div>

            <?php if (isset($_SESSION['error_message'])): ?>
              <div class="flex items-start gap-3 p-4 mb-6 text-sm rounded-xl bg-red-50 text-red-700 ring-1 ring-red-200">
                <svg class="w-5 h-5 mt-0.5 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                </svg>
                <div class="flex-1">
                  <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                </div>
              </div>
            <?php endif; ?>

            <form class="space-y-5" action="pages/auth_login.php" method="POST" autocomplete="on">
              <?php if (!empty($_SESSION['csrf_token'])): ?>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
              <?php endif; ?>

              <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <div class="mt-1 relative">
                  <input id="username" name="username" type="text" required
                         class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-4 focus:ring-djp-kuning/40 focus:border-djp-kuning transition"
                         placeholder="e.g. johndoe">
                  <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4">
                    <svg class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/></svg>
                  </div>
                </div>
              </div>

              <div>
                <div class="flex items-center justify-between">
                  <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                  <button type="button" id="togglePassword" class="text-xs font-medium text-gray-500 hover:text-gray-700">Tampilkan</button>
                </div>
                <div class="mt-1 relative">
                  <input id="password" name="password" type="password" required
                         class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-4 focus:ring-djp-kuning/40 focus:border-djp-kuning transition"
                         placeholder="••••••••">
                  <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4">
                    <svg id="eyeIcon" class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M12 5c-7.633 0-11 7-11 7s3.367 7 11 7 11-7 11-7-3.367-7-11-7zm0 12a5 5 0 110-10 5 5 0 010 10zm0-2.5A2.5 2.5 0 1012 7.5a2.5 2.5 0 000 5z"/>
                    </svg>
                  </div>
                </div>
              </div>

              <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                  <input type="checkbox" name="remember" class="rounded border-gray-300 text-gray-800 focus:ring-djp-kuning/40">
                  Ingat saya
                </label>
                <a href="#" class="text-sm font-medium text-gray-700 hover:text-gray-900 underline underline-offset-4">Lupa password?</a>
              </div>

              <div class="pt-2">
                <button type="submit" class="group w-full px-4 py-3 font-bold text-white bg-gray-900 rounded-xl shadow-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-900/30 transition transform active:scale-[.99]">
                  <span class="inline-flex items-center justify-center gap-2">
                    Masuk
                    <svg class="w-5 h-5 transition -translate-x-0 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M12 4l1.41 1.41L8.83 10H20v2H8.83l4.58 4.59L12 18l-8-8 8-8z"/>
                    </svg>
                  </span>
                </button>
              </div>
            </form>

            <div class="mt-8 text-xs text-gray-500">
              Dengan masuk, Anda menyetujui <a href="#" class="underline hover:text-gray-700">Ketentuan</a> dan <a href="#" class="underline hover:text-gray-700">Kebijakan Privasi</a>.
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script>
    // Toggle show/hide password
    (function(){
      const btn = document.getElementById('togglePassword');
      const input = document.getElementById('password');
      const icon  = document.getElementById('eyeIcon');
      if (!btn || !input) return;
      btn.addEventListener('click', () => {
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
        icon.style.opacity = isHidden ? '1' : '.6';
      });
    })();
  </script>
</body>
</html>
