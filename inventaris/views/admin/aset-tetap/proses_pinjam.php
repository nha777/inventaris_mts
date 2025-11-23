<?php
// proses_pinjam.php
session_start();
include 'koneksi.php'; // Sesuaikan file koneksi database Anda

if (isset($_POST['simpan_pinjam'])) {
    
    // 1. Ambil Data dari Form
    $id_aset = $_POST['id_aset'];
    $nama_peminjam = $_POST['nama_peminjam'];
    $tgl_kembali = $_POST['tgl_kembali_rencana'];
    $keterangan = $_POST['keterangan'];
    $kondisi = $_POST['kondisi_keluar'];
    
    // Generate Kode Transaksi (Contoh: PJ-20231123-001)
    $kode_transaksi = "PJ-" . date("YmdHis");
    
    // Ambil ID User yang sedang login (Admin)
    // Jika belum ada login system, bisa diset 1 atau 0 dulu
    $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1; 

    // 2. Query Insert ke Tabel Peminjaman
    // Perhatikan nama kolom sesuai screenshot Anda
    $query_insert = "INSERT INTO peminjaman 
    (kode_transaksi, id_user, id_aset, nama_peminjam, tgl_pinjam, tgl_kembali_rencana, status, kondisi_keluar, keterangan)
    VALUES 
    ('$kode_transaksi', '$id_user', '$id_aset', '$nama_peminjam', NOW(), '$tgl_kembali', 'dipinjam', '$kondisi', '$keterangan')";

    if (mysqli_query($conn, $query_insert)) {
        
        // 3. Update Status Barang di Tabel Aset Tetap agar tidak muncul di pencarian
        // Pastikan kolom status di tabel aset_tetap ada (misal: status_ketersediaan)
        // Jika belum ada, query ini bisa diskip atau sesuaikan
        mysqli_query($conn, "UPDATE aset_tetap SET status_ketersediaan = 'DIPINJAM' WHERE id = '$id_aset'");

        // Redirect Sukses
        echo "<script>alert('Peminjaman Berhasil Dicatat!'); window.location='peminjaman.php';</script>";
    
    } else {
        echo "Error: " . $query_insert . "<br>" . mysqli_error($conn);
    }
}
?>