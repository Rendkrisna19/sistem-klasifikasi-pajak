<?php 
$title = "Master Rekanan";
require_once '../config.php';
require_once '../templates/header.php';
require_once '../templates/sidebar.php';

// Ambil semua data rekanan dari database
$query = "SELECT * FROM rekanan ORDER BY nama_perusahaan ASC";
$result = mysqli_query($koneksi, $query);
?>

<main class="flex-1 overflow-y-auto">
    <div class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Master Data Rekanan</h1>
        <a href="auth_logout.php" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700">Logout</a>
    </div>

    <div class="p-8">
        <div class="mb-6">
            <button onclick="openModal()" class="px-4 py-2 font-semibold text-white bg-djp-kuning rounded-md hover:bg-yellow-400">
                + Tambah Rekanan
            </button>
        </div>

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

        <div class="bg-white p-6 rounded-lg shadow-md overflow-x-auto">
            <table class="w-full table-auto">
                <thead class="bg-gray-50 border-b-2 border-gray-200">
                    <tr>
                        <th class="p-3 text-sm font-semibold tracking-wide text-left">No</th>
                        <th class="p-3 text-sm font-semibold tracking-wide text-left">Nama Perusahaan</th>
                        <th class="p-3 text-sm font-semibold tracking-wide text-left">NPWP</th>
                        <th class="p-3 text-sm font-semibold tracking-wide text-left">Status PKP</th>
                        <th class="p-3 text-sm font-semibold tracking-wide text-left">Kontak</th>
                        <th class="p-3 text-sm font-semibold tracking-wide text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="border-b">
                            <td class="p-3 text-sm text-gray-700"><?= $no++; ?></td>
                            <td class="p-3 text-sm text-gray-700 font-bold"><?= htmlspecialchars($row['nama_perusahaan']); ?></td>
                            <td class="p-3 text-sm text-gray-700"><?= htmlspecialchars($row['npwp']); ?></td>
                            <td class="p-3 text-sm text-gray-700">
                                <span class="p-1.5 text-xs font-medium uppercase tracking-wider rounded-md <?= $row['status_pkp'] == 'PKP' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' ?>">
                                    <?= htmlspecialchars($row['status_pkp']); ?>
                                </span>
                            </td>
                            <td class="p-3 text-sm text-gray-700"><?= htmlspecialchars($row['kontak']); ?></td>
                            <td class="p-3 text-sm text-gray-700 text-center">
                                <button onclick="editModal(<?= htmlspecialchars(json_encode($row)); ?>)" class="text-blue-500 hover:text-blue-700 mr-2">Edit</button>
                                <a href="rekanan_action.php?action=hapus&id=<?= $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="text-red-500 hover:text-red-700">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="p-3 text-sm text-gray-700 text-center">Belum ada data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div id="rekananModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="p-4 border-b flex justify-between items-center">
            <h3 id="modalTitle" class="text-xl font-bold">Tambah Rekanan</h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-800">&times;</button>
        </div>
        <form action="rekanan_action.php" method="POST" class="p-6 space-y-4">
            <input type="hidden" name="action" id="modalAction" value="tambah">
            <input type="hidden" name="id" id="modalId">

            <div>
                <label for="nama_perusahaan" class="block text-sm font-medium text-gray-700">Nama Perusahaan</label>
                <input type="text" id="nama_perusahaan" name="nama_perusahaan" required class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-djp-kuning focus:ring focus:ring-djp-kuning focus:ring-opacity-50">
            </div>
            <div>
                <label for="npwp" class="block text-sm font-medium text-gray-700">NPWP</label>
                <input type="text" id="npwp" name="npwp" required class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-djp-kuning focus:ring focus:ring-djp-kuning focus:ring-opacity-50">
            </div>
            <div>
                <label for="status_pkp" class="block text-sm font-medium text-gray-700">Status PKP</label>
                <select id="status_pkp" name="status_pkp" required class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-djp-kuning focus:ring focus:ring-djp-kuning focus:ring-opacity-50">
                    <option value="PKP">PKP (Pengusaha Kena Pajak)</option>
                    <option value="Non-PKP">Non-PKP</option>
                </select>
            </div>
            <div>
                <label for="kontak" class="block text-sm font-medium text-gray-700">Kontak (No. HP/Email)</label>
                <input type="text" id="kontak" name="kontak" class="w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-djp-kuning focus:ring focus:ring-djp-kuning focus:ring-opacity-50">
            </div>

            <div class="flex justify-end pt-4">
                <button type="button" onclick="closeModal()" class="px-4 py-2 mr-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Batal</button>
                <button type="submit" class="px-4 py-2 text-white bg-djp-kuning rounded-md hover:bg-yellow-400">Simpan</button>
            </div>
        </form>
    </div>
</div>


<script>
    const modal = document.getElementById('rekananModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalAction = document.getElementById('modalAction');
    const modalId = document.getElementById('modalId');
    const form = modal.querySelector('form');

    // Field form
    const namaPerusahaanField = document.getElementById('nama_perusahaan');
    const npwpField = document.getElementById('npwp');
    const statusPkpField = document.getElementById('status_pkp');
    const kontakField = document.getElementById('kontak');

    function openModal() {
        form.reset();
        modalTitle.textContent = 'Tambah Rekanan';
        modalAction.value = 'tambah';
        modalId.value = '';
        modal.classList.remove('hidden');
    }

    function closeModal() {
        modal.classList.add('hidden');
    }

    function editModal(data) {
        form.reset();
        modalTitle.textContent = 'Edit Rekanan';
        modalAction.value = 'edit';
        modalId.value = data.id;
        
        // Isi form dengan data yang ada
        namaPerusahaanField.value = data.nama_perusahaan;
        npwpField.value = data.npwp;
        statusPkpField.value = data.status_pkp;
        kontakField.value = data.kontak;

        modal.classList.remove('hidden');
    }

    // Tutup modal jika klik di luar area modal
    window.onclick = function(event) {
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

</div> </body>
</html>