<?php
// WAJIB DI ATAS: Panggil Pusat Kendali dulu untuk dapatkan $koneksi dan $PENGATURAN
require_once '../config.php';

// Proteksi Halaman, pastikan sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// Siapkan variabel untuk judul halaman
$title = "Pengaturan Sistem";

// Panggil file-file tampilan
require_once '../templates/header.php';
require_once '../templates/sidebar.php';
?>

<main class="flex-1 overflow-y-auto">
    <div class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Pengaturan</h1>
        <a href="auth_logout.php" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700">Logout</a>
    </div>

    <div class="p-8">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
                <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <form action="pengaturan_action.php" method="POST" enctype="multipart/form-data">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold mb-6 border-b pb-4">Pengaturan Umum & Branding</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="nama_sistem" class="block text-sm font-medium text-gray-700">Nama Sistem</label>
                            <input type="text" id="nama_sistem" name="nama_sistem" value="<?= htmlspecialchars($PENGATURAN['nama_sistem']); ?>" required class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-djp-kuning focus:ring focus:ring-djp-kuning focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="logo" class="block text-sm font-medium text-gray-700">Ganti Logo Sistem</label>
                            <input type="file" id="logo" name="logo" class="w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-50 file:text-djp-kuning hover:file:bg-yellow-100">
                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti logo. Format: PNG, JPG, GIF.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold mb-6 border-b pb-4">Logo Saat Ini</h3>
                    <div class="text-center mb-8">
                         <img src="../<?= htmlspecialchars($PENGATURAN['path_logo']) ?>" alt="Logo Saat Ini" class="w-32 h-32 mx-auto mb-2 object-contain">
                    </div>

                    <h3 class="text-xl font-bold mb-6 border-b pb-4">Pengaturan Pajak</h3>
                     <div>
                        <label for="tarif_ppn" class="block text-sm font-medium text-gray-700">Tarif PPN (%)</label>
                         <input type="number" step="0.01" id="tarif_ppn" name="tarif_ppn" value="<?= htmlspecialchars($PENGATURAN['tarif_ppn']); ?>" required class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-djp-kuning focus:ring focus:ring-djp-kuning focus:ring-opacity-50">
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="px-6 py-3 font-semibold text-white bg-djp-kuning rounded-md hover:bg-yellow-400">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</main>

<?php
// Panggil footer
require_once '../templates/footer.php';
?>