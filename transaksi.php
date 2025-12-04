<?php
// index.php (Halaman Transaksi Kas)

include 'koneksi.php';

// --- BAGIAN PENGAMBILAN DATA (READ) ---

// 🟢 PERBAIKAN 1: Ambil Daftar Mahasiswa untuk Dropdown Form
// Menggunakan endpoint /mahasiswa dan kolom id_mahasiswa
$daftar_mahasiswa = ambilDataSupabase('/rest/v1/mahasiswa?select=id_mahasiswa,nama&order=nama.asc');

// 🟢 PERBAIKAN 2: Ambil Data Transaksi Kas (dengan Join/Embedding)
// Menggunakan relasi 'mahasiswa(nama)'
$data_transaksi = ambilDataSupabase('/rest/v1/transaksi_kas?select=*,mahasiswa(nama)&order=tanggal_bayar.desc');

// C. Hitung Total Kas
$total_kas = 0;
if (is_array($data_transaksi) && !empty($data_transaksi)) {
    foreach ($data_transaksi as $transaksi) {
        if (isset($transaksi['jumlah_bayar'])) {
             $total_kas += (float)$transaksi['jumlah_bayar'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Aplikasi Pendataan Kas Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .container { max-width: 900px; }
        table { border-collapse: collapse; }
    </style>
</head>
<body class="bg-gray-50 p-4">
    <a href="index.php" class="text-indigo-600 hover:text-indigo-800 font-semibold flex items-center mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
        Kembali ke Dashboard
    </a>
    <div class="container mx-auto bg-white p-6 rounded-lg shadow-xl">
        <h1 class="text-3xl font-bold text-center text-indigo-700 mb-6">💰 Pendataan Pembayaran Kas Kelas</h1>
        
        <div class="total bg-indigo-100 p-4 rounded-lg text-center mb-6 border-l-4 border-indigo-500">
            <p class="text-lg text-indigo-800">Total Saldo Kas Saat Ini:</p>
            <strong class="text-3xl font-extrabold text-indigo-900">
                Rp <?php echo number_format($total_kas, 0, ',', '.'); ?>
            </strong>
        </div>

        <hr class="my-6 border-gray-200">
        
        <h2 class="text-2xl font-semibold text-gray-700 mb-4">➕ Tambah Pembayaran Baru</h2>
        <form action="proses_tambah.php" method="POST" class="space-y-4">
            <div>
                <label for="id_mahasiswa" class="block text-sm font-medium text-gray-700">Mahasiswa:</label>
                <select name="id_mahasiswa" id="id_mahasiswa" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md shadow-sm">
                    <option value="">Pilih Mahasiswa</option>
                    <?php if (is_array($daftar_mahasiswa) && !empty($daftar_mahasiswa)): ?>
                        <?php foreach ($daftar_mahasiswa as $mahasiswa): ?>
                            <option value="<?php echo $mahasiswa['id_mahasiswa']; ?>">
                                <?php echo htmlspecialchars($mahasiswa['nama']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>Gagal memuat data mahasiswa</option>
                    <?php endif; ?>
                </select>
            </div>
            
            <div>
                <label for="jumlah_bayar" class="block text-sm font-medium text-gray-700">Jumlah Bayar (Rp):</label>
                <input type="number" name="jumlah_bayar" id="jumlah_bayar" required min="100" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md p-2" placeholder="Contoh: 5000">
            </div>
            
            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan:</label>
                <input type="text" name="keterangan" id="keterangan" value="Pembayaran Kas" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md p-2">
            </div>
            
            <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                Simpan Transaksi
            </button>
        </form>
        
        <hr class="my-6 border-gray-200">

        <h2 class="text-2xl font-semibold text-gray-700 mb-4">📊 Riwayat Transaksi</h2>
        <div class="overflow-x-auto shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mahasiswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Bayar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (is_array($data_transaksi) && !empty($data_transaksi)): ?>
                        <?php $no = 1; foreach ($data_transaksi as $transaksi): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $no++; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($transaksi['mahasiswa']['nama'] ?? 'N/A'); ?>
                            </td> 
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-bold">Rp <?php echo number_format($transaksi['jumlah_bayar'] ?? 0, 0, ',', '.'); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('d M Y H:i', strtotime($transaksi['tanggal_bayar'] ?? '')); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($transaksi['keterangan'] ?? ''); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data transaksi atau gagal memuat data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>