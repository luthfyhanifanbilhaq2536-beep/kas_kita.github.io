<?php
    // koneksi.php (Tambahkan fungsi ini)
// proses_tambah.php

include 'koneksi.php';

// Pastikan request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil dan Sanitasi Input
    $id_siswa = isset($_POST['id_siswa']) ? (int)$_POST['id_siswa'] : 0;
    $jumlah_bayar = isset($_POST['jumlah_bayar']) ? (float)$_POST['jumlah_bayar'] : 0.0;
    // Gunakan htmlspecialchars untuk mencegah XSS jika data ditampilkan kembali
    $keterangan = isset($_POST['keterangan']) ? htmlspecialchars(trim($_POST['keterangan'])) : '';

    // 2. Validasi Data Dasar
    if ($id_siswa > 0 && $jumlah_bayar > 0) {
        
        // 3. Panggil Fungsi Tambah Transaksi
        $result = tambahTransaksi($id_siswa, $jumlah_bayar, $keterangan);

        // 4. Periksa Hasil
        // Supabase REST API akan mengembalikan array data jika sukses.
        if (isset($result[0]['id_transaksi'])) { 
            // Sukses! Redirect kembali ke halaman utama
            header("Location: index.php?status=sukses");
            exit();
        } else {
            // Gagal, mungkin karena RLS atau error API
            // Anda bisa mencetak error untuk debugging: print_r($result);
            header("Location: index.php?status=gagal");
            exit();
        }
        
    } else {
        // Data input tidak valid
        header("Location: index.php?status=input_invalid");
        exit();
    }

} else {
    // Jika diakses tanpa submit form, arahkan ke halaman utama
    header("Location: index.php");
    exit();
}
?>