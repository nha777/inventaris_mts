<?php
require_once '../config/database.php';

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // 1. Hapus Data Ketergantungan Dulu (Riwayat Maintenance)
    // Agar tidak error foreign key constraint
    $sql_riwayat = "DELETE FROM riwayat_maintenance WHERE id_aset = $id";
    mysqli_query($conn, $sql_riwayat);

    // 2. Hapus Aset Utama
    $sql_aset = "DELETE FROM aset_tetap WHERE id_aset = $id";
    
    if(mysqli_query($conn, $sql_aset)) {
        echo "<script>
                alert('Data aset berhasil dihapus permanen.');
                // Kembali ke index
                window.location.href = '../views/admin/aset-tetap/index.php';
              </script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
}
?>