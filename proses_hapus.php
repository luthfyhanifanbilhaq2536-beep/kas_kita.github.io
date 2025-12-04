<?php
// proses_hapus.php

include 'koneksi.php';

// Cek ID yang dikirim
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id_mahasiswa = (int)$_GET['id'];
    
    // Panggil fungsi Hapus Mahasiswa
    $result = hapusMahasiswa($id_mahasiswa); // Pastikan ini memanggil id_mahasiswa

    // Debugging (Coba Uncomment ini untuk melihat respon API)
    // echo "ID Dihapus: " . $id_mahasiswa;
    // echo "<pre>"; print_r($result); echo "</pre>"; die();
    
    // Jika result adalah array kosong, diasumsikan sukses
    if (is_array($result) && empty($result)) {
        header("Location: data_mahasiswa.php?status=sukses_hapus");
        exit();
    } else {
        // Gagal (RLS error atau API error)
        header("Location: data_mahasiswa.php?status=gagal_hapus");
        exit();
    }
    
} else {
    header("Location: data_mahasiswa.php?status=id_invalid");
    exit();
}
?>