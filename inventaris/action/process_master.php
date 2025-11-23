<?php
require_once '../config/database.php';

$aksi = $_POST['aksi'];

if ($aksi == 'tambah_lokasi') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lokasi']);
    $ket  = mysqli_real_escape_string($conn, $_POST['keterangan']);
    
    $query = "INSERT INTO lokasi (nama_lokasi, keterangan) VALUES ('$nama', '$ket')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: ../views/admin/master-data/index.php?status=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} elseif ($aksi == 'update_lokasi') {
    $id   = (int)$_POST['id_lokasi'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lokasi']);
    $ket  = mysqli_real_escape_string($conn, $_POST['keterangan']);
    
    $query = "UPDATE lokasi SET nama_lokasi='$nama', keterangan='$ket' WHERE id_lokasi=$id";
    
    if(mysqli_query($conn, $query)) {
        header("Location: ../views/admin/master-data/index.php?status=updated");
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} elseif ($aksi == 'tambah_kategori') {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis_aset']);
    
    $query = "INSERT INTO kategori (nama_kategori, jenis_aset) VALUES ('$nama', '$jenis')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: ../views/admin/master-data/index.php?status=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} elseif ($aksi == 'update_kategori') {
    $id    = (int)$_POST['id_kategori'];
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis_aset']);
    
    $query = "UPDATE kategori SET nama_kategori='$nama', jenis_aset='$jenis' WHERE id_kategori=$id";
    
    if(mysqli_query($conn, $query)) {
        header("Location: ../views/admin/master-data/index.php?status=updated");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
