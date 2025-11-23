<?php
require_once '../config/database.php';

// --- PROSES 1: TAMBAH BARANG BARU ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['aksi'] == 'tambah') {

    $nama   = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $id_kat = (int)$_POST['id_kategori'];
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $harga  = (int)$_POST['harga_satuan'];
    $stok   = (int)$_POST['stok_awal'];

    // Insert Data Master Barang
    $sql = "INSERT INTO barang_habis_pakai (nama_barang, id_kategori, stok, satuan, harga_satuan) 
            VALUES ('$nama', '$id_kat', '$stok', '$satuan', '$harga')";

    if (mysqli_query($conn, $sql)) {
        $id_barang_baru = mysqli_insert_id($conn);

        // Jika ada stok awal, Catat di Riwayat
        if ($stok > 0) {
            $id_user = 1; 
            $sql_riwayat = "INSERT INTO riwayat_stok (id_barang, jenis_mutasi, jumlah, keterangan, id_user) 
                            VALUES ('$id_barang_baru', 'masuk', '$stok', 'Stok Awal (Item Baru)', '$id_user')";
            mysqli_query($conn, $sql_riwayat);
        }

        echo "<script>
                alert('Berhasil mendaftarkan item: $nama');
                window.location.href = '../views/admin/habis-pakai/index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// --- PROSES 2: UPDATE DATA BARANG (BARU DITAMBAHKAN) ---
elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['aksi'] == 'update') {

    $id_barang = (int)$_POST['id_barang'];
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $id_kat    = (int)$_POST['id_kategori'];
    $satuan    = mysqli_real_escape_string($conn, $_POST['satuan']);
    $harga     = (int)$_POST['harga_satuan'];

    // Update Data Master (Tanpa Stok)
    $sql = "UPDATE barang_habis_pakai SET 
            nama_barang = '$nama',
            id_kategori = '$id_kat',
            satuan      = '$satuan',
            harga_satuan= '$harga'
            WHERE id_barang = $id_barang";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Data barang berhasil diperbarui!');
                window.location.href = '../views/admin/habis-pakai/index.php';
              </script>";
    } else {
        echo "Error Update: " . mysqli_error($conn);
    }
}
?>
