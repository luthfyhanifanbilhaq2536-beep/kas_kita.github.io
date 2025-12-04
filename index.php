<?php
include 'koneksi.php';

// 🟢 PERBAIKAN 1: Ambil Daftar Mahasiswa (untuk Dropdown)
// Mengganti '/rest/v1/siswa' menjadi '/rest/v1/mahasiswa'
// Mengganti kolom ID 'id_siswa' menjadi 'id_mahasiswa'
$daftar_mahasiswa = ambilDataSupabase('/rest/v1/mahasiswa?select=id_mahasiswa,nama&order=nama.asc');

// 🟢 PERBAIKAN 2: Ambil Data Transaksi (Query Join)
// Mengganti nama relasi 'siswa(nama)' menjadi 'mahasiswa(nama)'
$data_transaksi = ambilDataSupabase('/rest/v1/transaksi_kas?select=*,mahasiswa(nama)&order=tanggal_bayar.desc'); 
// Perhatikan: Transaksi kas juga harus memiliki Policy SELECT (dan INSERT/DELETE)
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Aplikasi Kas Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .container { max-width: 900px; }
    </style>
</head>
<body class="bg-gray-100 p-8">

    <div class="container mx-auto bg-white p-8 rounded-xl shadow-2xl">
        <h1 class="text-4xl font-extrabold text-center text-indigo-800 mb-10">
            📊 Dashboard Pendataan Kas Kelas
        </h1>
        
        <div class="grid md:grid-cols-2 gap-8 mt-10">
            
            <a href="transaksi.php" class="block p-6 bg-green-500 hover:bg-green-600 transition duration-300 rounded-lg shadow-xl hover:shadow-2xl">
                <div class="text-white">
                    <h2 class="text-3xl font-bold mb-2">💰 Transaksi Kas</h2>
                    <p class="text-lg">Catat dan lihat riwayat pembayaran kas siswa.</p>
                </div>
            </a>
            
            <a href="data_mahasiswa.php" class="block p-6 bg-blue-500 hover:bg-blue-600 transition duration-300 rounded-lg shadow-xl hover:shadow-2xl">
                <div class="text-white">
                    <h2 class="text-3xl font-bold mb-2">👤 Data Siswa</h2>
                    <p class="text-lg">Kelola daftar mahasiswa yang terdaftar di kelas.</p>
                </div>
            </a>
            
        </div>
        
    </div>
</body>
</html>