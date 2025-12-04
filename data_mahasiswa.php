<?php
// data_mahasiswa.php

include 'koneksi.php';

// Inisialisasi variabel result (untuk debugging)
$result = null;

// --- Bagian Logika Tambah Mahasiswa (CREATE) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah_mahasiswa'])) { 
    $nama_mahasiswa = isset($_POST['nama_mahasiswa']) ? htmlspecialchars(trim($_POST['nama_mahasiswa'])) : ''; 
    
    if (!empty($nama_mahasiswa)) {
        $result = tambahMahasiswa($nama_mahasiswa); 

        // Cek ID Mahasiswa yang baru dibuat
        if (isset($result[0]['id_mahasiswa'])) { 
            header("Location: data_mahasiswa.php?status=sukses");
            exit();
        } else {
            // Jika GAGAL, $result akan menampilkan respons API error.
            // Kita biarkan script berlanjut ke bagian HTML untuk menampilkan debug.
        }
    } else {
        header("Location: data_mahasiswa.php?status=nama_kosong");
        exit();
    }
}

// Ambil Daftar Mahasiswa (di bawah logika POST agar data baru bisa langsung ditampilkan)
// 🟢 PERBAIKAN KRITIS: Ganti '/rest/v1/siswa' menjadi '/rest/v1/mahasiswa'
$daftar_mahasiswa = ambilDataSupabase('/rest/v1/mahasiswa?select=id_mahasiswa,nama&order=nama.asc'); 

// --- Debugging READ Data Langsung ---
// Tampilkan data yang dibaca dari API untuk memastikan SELECT berhasil
if (!is_array($daftar_mahasiswa) && $daftar_mahasiswa !== null) {
    echo "<h3>GAGAL MEMBACA DATA (NON-ARRAY RESPONS)!</h3>";
    echo "<pre>"; print_r($daftar_mahasiswa); echo "</pre>";
    // Jika respons bukan array, kita paksa array kosong agar HTML tidak error.
    $daftar_mahasiswa = []; 
}
// --- Akhir Debugging READ ---

// Tambahkan pesan status
$status_message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'sukses') {
        $status_message = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert"><p>✅ Mahasiswa berhasil ditambahkan!</p></div>';
    } elseif ($_GET['status'] == 'gagal_simpan') {
        $status_message = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert"><p>❌ Gagal menyimpan data mahasiswa. Cek RLS atau koneksi API.</p></div>';
    } elseif ($_GET['status'] == 'sukses_hapus') {
        $status_message = '<div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4" role="alert"><p>🗑️ Mahasiswa berhasil dihapus.</p></div>';
    } elseif ($_GET['status'] == 'gagal_hapus') {
        $status_message = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert"><p>❌ Gagal menghapus mahasiswa. Cek RLS atau koneksi API.</p></div>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>.container { max-width: 900px; }</style>
</head>
<body class="bg-gray-100 p-8">
    <a href="index.php" class="text-indigo-600 hover:text-indigo-800 font-semibold flex items-center mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
        Kembali ke Dashboard
    </a>

    <div class="container mx-auto bg-white p-8 rounded-xl shadow-2xl">
        <h1 class="text-3xl font-bold text-center text-blue-700 mb-6">👤 Pengelolaan Data Mahasiswa</h1>
        
        <?php echo $status_message; ?>

        <?php 
        // Logika ini hanya berjalan jika ada POST request yang GAGAL dan $result tidak kosong
        if ($_SERVER["REQUEST_METHOD"] == "POST" && $result !== null && !isset($result[0]['id_mahasiswa'])): 
        ?>
            <div class="bg-red-200 border-l-4 border-red-700 text-red-800 p-4 mb-4">
                <h3 class="font-bold">❌ GAGAL INSERT! Respons API Supabase:</h3>
                <p>Cek pesan di bawah untuk mengetahui alasannya (RLS, NOT NULL, atau Tipe Data):</p>
                <pre class="mt-2 p-2 bg-red-100 border rounded text-xs overflow-auto"><?php print_r($result); ?></pre>
            </div>
        <?php endif; ?>
        <h2 class="text-xl font-semibold text-gray-700 mb-4">➕ Tambah Mahasiswa Baru</h2>
        <form method="POST" action="data_mahasiswa.php" class="mb-8 space-y-4 p-4 border rounded-lg"> 
            <div>
                <label for="nama_mahasiswa" class="block text-sm font-medium text-gray-700">Nama Lengkap Mahasiswa:</label>
                <input type="text" name="nama_mahasiswa" id="nama_mahasiswa" required class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md p-2" placeholder="Masukkan nama mahasiswa">
            </div>
            <button type="submit" name="tambah_mahasiswa" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                Simpan Mahasiswa
            </button>
        </form>
        
        <hr class="my-6 border-gray-200">

        <h2 class="text-2xl font-semibold text-gray-700 mb-4">Daftar Mahasiswa</h2>
        <div class="overflow-x-auto shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Mahasiswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php 
                    if (is_array($daftar_mahasiswa) && !empty($daftar_mahasiswa)): 
                    ?>
                        <?php foreach ($daftar_mahasiswa as $mahasiswa): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $mahasiswa['id_mahasiswa'] ?? 'N/A'; ?></td> 
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($mahasiswa['nama'] ?? 'N/A'); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="edit_mahasiswa.php?id=<?php echo $mahasiswa['id_mahasiswa'] ?? ''; ?>" 
                                    class="text-indigo-600 hover:text-indigo-900">Edit</a> |
                                
                                <a href="proses_hapus.php?id=<?php echo $mahasiswa['id_mahasiswa'] ?? ''; ?>" 
                                    class="text-red-600 hover:text-red-900" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus mahasiswa <?php echo $mahasiswa['nama'] ?? ''; ?>?');">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data mahasiswa atau gagal memuat data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>