<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_aset   = (int)$_POST['id_aset'];
    $tgl       = $_POST['tgl_maintenance'];
    $pelaksana = mysqli_real_escape_string($conn, $_POST['pelaksana']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $biaya     = (int)$_POST['biaya'];
    $kondisi   = $_POST['kondisi_akhir'];

    // 1. INSERT ke Tabel Riwayat
    $sql_insert = "INSERT INTO riwayat_maintenance (id_aset, tgl_maintenance, deskripsi_kegiatan, biaya, pelaksana) 
                   VALUES ('$id_aset', '$tgl', '$deskripsi', '$biaya', '$pelaksana')";

    if (mysqli_query($conn, $sql_insert)) {
        
        // 2. UPDATE Data Induk Aset (Kondisi & Tanggal Servis Terakhir)
        $sql_update = "UPDATE aset_tetap 
                       SET kondisi = '$kondisi', 
                           tgl_maintenance_terakhir = '$tgl' 
                       WHERE id_aset = '$id_aset'";
        
        mysqli_query($conn, $sql_update);

        echo "<script>
                alert('Laporan servis berhasil disimpan!');
                window.location.href = '../views/admin/aset-tetap/detail.php?id=$id_aset';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
