<?php
require_once '../config/database.php';

$type = $_GET['type'];
$id   = (int)$_GET['id'];

if ($type == 'lokasi') {
    // CEK 1: Apakah Lokasi dipakai di Aset Tetap?
    $cek = mysqli_query($conn, "SELECT COUNT(*) as jum FROM aset_tetap WHERE id_lokasi=$id");
    $data = mysqli_fetch_assoc($cek);
    
    if ($data['jum'] > 0) {
        echo "<script>
            alert('GAGAL: Ruangan ini tidak bisa dihapus karena masih berisi " . $data['jum'] . " aset tetap.');
            window.location.href = '../views/admin/master-data/index.php';
        </script>";
        exit;
    }
    
    // Jika aman, Hapus
    mysqli_query($conn, "DELETE FROM lokasi WHERE id_lokasi=$id");
    header("Location: ../views/admin/master-data/index.php?msg=deleted");

} elseif ($type == 'kategori') {
    // CEK 1: Apakah dipakai di Aset Tetap?
    $cek1 = mysqli_query($conn, "SELECT COUNT(*) as jum FROM aset_tetap WHERE id_kategori=$id");
    $d1   = mysqli_fetch_assoc($cek1);
    
    // CEK 2: Apakah dipakai di Barang Habis Pakai?
    $cek2 = mysqli_query($conn, "SELECT COUNT(*) as jum FROM barang_habis_pakai WHERE id_kategori=$id");
    $d2   = mysqli_fetch_assoc($cek2);
    
    if ($d1['jum'] > 0 || $d2['jum'] > 0) {
        echo "<script>
            alert('GAGAL: Kategori ini sedang digunakan oleh " . ($d1['jum'] + $d2['jum']) . " barang. Hapus barangnya dulu.');
            window.location.href = '../views/admin/master-data/index.php';
        </script>";
        exit;
    }
    
    // Jika aman, Hapus
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori=$id");
    header("Location: ../views/admin/master-data/index.php?msg=deleted");
}
?>
