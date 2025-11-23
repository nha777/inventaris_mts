<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $jenis      = $_POST['jenis_transaksi']; // masuk / keluar
    $id_barang  = (int)$_POST['id_barang'];
    $tgl        = $_POST['tanggal'];
    $jumlah     = (int)$_POST['jumlah'];
    $ket_input  = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $id_user    = 1; // Dummy Admin (Nanti diganti session login)

    // Validasi stok
    if($jumlah < 1) {
        die("Jumlah harus lebih dari 0");
    }

    // 1. Cek Stok Saat Ini (Untuk validasi akhir)
    $query_cek = mysqli_query($conn, "SELECT stok FROM barang_habis_pakai WHERE id_barang = $id_barang");
    $data_barang = mysqli_fetch_assoc($query_cek);
    $stok_lama = $data_barang['stok'];

    if ($jenis == 'keluar') {
        if ($stok_lama < $jumlah) {
            echo "<script>alert('Gagal! Stok tidak mencukupi.'); window.history.back();</script>";
            exit;
        }
        // Logika Kurang
        $sql_update = "UPDATE barang_habis_pakai SET stok = stok - $jumlah WHERE id_barang = $id_barang";
        $teks_ket   = "Diambil oleh: " . $ket_input;
    } else {
        // Logika Tambah
        $sql_update = "UPDATE barang_habis_pakai SET stok = stok + $jumlah WHERE id_barang = $id_barang";
        $teks_ket   = "Masuk dari: " . $ket_input;
    }

    // 2. Eksekusi Update Stok
    if (mysqli_query($conn, $sql_update)) {
        
        // 3. Catat Riwayat (Kartu Stok)
        $sql_log = "INSERT INTO riwayat_stok (id_barang, jenis_mutasi, jumlah, keterangan, tgl_mutasi, id_user) 
                    VALUES ('$id_barang', '$jenis', '$jumlah', '$teks_ket', '$tgl', '$id_user')";
        
        mysqli_query($conn, $sql_log);

        echo "<script>
                alert('Transaksi berhasil disimpan!');
                window.location.href = '../views/admin/habis-pakai/index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
