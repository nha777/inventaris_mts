<?php
require_once '../config/database.php';

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // 1. Hapus Data Ketergantungan Dulu (Riwayat Stok / Kartu Stok)
    // Ini penting agar database tidak menolak penghapusan
    $sql_riwayat = "DELETE FROM riwayat_stok WHERE id_barang = $id";
    mysqli_query($conn, $sql_riwayat);

    // 2. Hapus Barang Utama
    $sql_barang = "DELETE FROM barang_habis_pakai WHERE id_barang = $id";
    
    if(mysqli_query($conn, $sql_barang)) {
        echo "<script>
                alert('Barang dan seluruh riwayat stoknya berhasil dihapus.');
                window.location.href = '../views/admin/habis-pakai/index.php';
              </script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
}
?>
