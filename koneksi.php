<?php
// koneksi.php (VERSI FINAL - KOREKSI ENDPOINT)

// Kredensial Supabase (Tetap)
define('SUPABASE_URL', 'https://rrezlkmvbmhghtluegkn.supabase.co');
define('SUPABASE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InJyZXpsa212Ym1oZ2h0bHVlZ2tuIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjQ1OTUxOTAsImV4cCI6MjA4MDE3MTE5MH0.HGamApwY_Beu1ZveI87BiN-QVOuzqcaa_HaFpdLCjTI');

// --- BAGIAN 1: FUNGSI PEMBANTU (HELPER FUNCTIONS) ---

function get_curl_headers($method = 'GET') {
    $headers = [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY,
        'Content-Type: application/json',
    ];
    if ($method === 'POST' || $method === 'PATCH') {
        $headers[] = 'Prefer: return=representation';
    }
    return $headers;
}

function execute_curl($endpoint, $method = 'GET', $data = null) {
    $url = SUPABASE_URL . $endpoint;
    $curl = curl_init();
    
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => get_curl_headers($method),
        CURLOPT_TIMEOUT => 10,
    ]);

    if ($data !== null && in_array($method, ['POST', 'PATCH'])) {
        $data_json = json_encode($data);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data_json);
    }
    
    $response = curl_exec($curl);
    curl_close($curl);
    return json_decode($response, true);
}

// --- BAGIAN 2: FUNGSI CRUD KHUSUS ---

function ambilDataSupabase($endpoint) {
    return execute_curl($endpoint, 'GET');
}

function tambahTransaksi($id_mahasiswa, $jumlah_bayar, $keterangan) {
    $endpoint = '/rest/v1/transaksi_kas';
    
    $data = [
        'id_mahasiswa' => (int)$id_mahasiswa,
        'jumlah_bayar' => (float)$jumlah_bayar,
        'tanggal_bayar' => date('Y-m-d H:i:s'), 
        'keterangan' => $keterangan
    ];
    
    return execute_curl($endpoint, 'POST', $data);
}

function tambahMahasiswa($nama_mahasiswa) {
    // ✅ KOREKSI ENDPOINT: Menggunakan nama tabel yang benar: 'mahasiswa'
    $endpoint = '/rest/v1/mahasiswa'; 
    
    $data = [
        'nama' => $nama_mahasiswa
    ];
    
    return execute_curl($endpoint, 'POST', $data);
}

function hapusMahasiswa($id_mahasiswa) {
    // ✅ KOREKSI ENDPOINT: Menggunakan nama tabel yang benar: 'mahasiswa'
    // Menggunakan nama kolom ID 'id_mahasiswa' untuk filter
    $endpoint = '/rest/v1/mahasiswa?id_mahasiswa=eq.' . (int)$id_mahasiswa;
    
    return execute_curl($endpoint, 'DELETE', null);
}
?>