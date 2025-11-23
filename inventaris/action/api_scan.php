<?php
// File: action/api_scan.php

// 1. Setup Koneksi & Header
header('Content-Type: application/json'); // Agar output dibaca sebagai JSON oleh Javascript
require_once '../config/database.php';

// 2. Cek Metode Request (Harus POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan']);
    exit;
}

// 3. Ambil Data JSON dari Javascript
$input = json_decode(file_get_contents('php://input'), true);
$qr_code = isset($input['qr_code']) ? trim($input['qr_code']) : '';
$mode    = isset($input['mode']) ? $input['mode'] : 'manual'; // manual, KB, RR, RB

// Validasi Input Kosong
if (empty($qr_code)) {
    echo json_encode(['status' => 'error', 'message' => 'QR Code tidak terbaca']);
    exit;
}

// 4. Cek Keberadaan Barang di Database
$sql_cek = "SELECT * FROM aset_tetap WHERE kode_barang = ?";
$stmt = mysqli_prepare($conn, $sql_cek);
mysqli_stmt_bind_param($stmt, "s", $qr_code);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($result);

if (!$barang) {
    echo json_encode(['status' => 'not_found', 'message' => 'Barang tidak ditemukan dalam sistem']);
    exit;
}

// 5. Logika Utama: Manual vs Update Otomatis
// ... kode atas ...

// 5. Logika Utama
$response_data = [
    'id_aset'     => $barang['id_aset'], // <--- INI WAJIB ADA BUAT REDIRECT
    'nama_barang' => $barang['nama_barang'],
    'kode_barang' => $barang['kode_barang'],
    'lokasi_id'   => $barang['id_lokasi'],
    'foto'        => $barang['foto_barang']
];

// ... kode bawah ...


if ($mode === 'manual') {
    // --- MODE BACA SAJA ---
    // Kembalikan data barang apa adanya
    $response_data['status_terkini'] = $barang['kondisi'];
    
    echo json_encode([
        'status' => 'success',
        'action' => 'read',
        'data'   => $response_data,
        'message' => 'Data ditemukan'
    ]);

} else {
    // --- MODE UPDATE CEPAT (KB/RR/RB) ---
    // Update kondisi barang di database
    
    // Validasi nilai mode agar sesuai enum database ('KB', 'RR', 'RB')
    $valid_status = ['KB', 'RR', 'RB'];
    if (!in_array($mode, $valid_status)) {
        echo json_encode(['status' => 'error', 'message' => 'Status tidak valid']);
        exit;
    }

    $sql_update = "UPDATE aset_tetap SET kondisi = ? WHERE id_aset = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "si", $mode, $barang['id_aset']);
    
    if (mysqli_stmt_execute($stmt_update)) {
        // Jika berhasil, kembalikan status baru
        $response_data['status_terkini'] = $mode;
        
        echo json_encode([
            'status' => 'success',
            'action' => 'update',
            'data'   => $response_data,
            'message' => 'Status berhasil diubah menjadi ' . $mode
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate database']);
    }
}
?>
