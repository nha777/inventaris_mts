<?php
// File: action/process_aset.php
require_once '../config/database.php';

// Pastikan tombol simpan ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['aksi'] == 'tambah') {

    // 1. Ambil Data Form
    $nama_dasar = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori   = $_POST['id_kategori'];
    $lokasi     = $_POST['id_lokasi'];
    $kondisi    = $_POST['kondisi'];
    $sumber     = mysqli_real_escape_string($conn, $_POST['sumber_dana']);
    $harga      = !empty($_POST['harga_beli']) ? $_POST['harga_beli'] : 0;
    $spesifikasi= mysqli_real_escape_string($conn, $_POST['spesifikasi']);
    $tgl_masuk  = $_POST['tanggal_masuk']; 

    // Data Maintenance
    $perlu_maint  = isset($_POST['perlu_maintenance']) ? 1 : 0;
    $interval     = !empty($_POST['interval_maintenance']) ? $_POST['interval_maintenance'] : 0;
    $satuan_maint = $_POST['satuan_maintenance'];

    // Jumlah Loop
    $jumlah_loop = (int)$_POST['jumlah_input'];
    if($jumlah_loop < 1) $jumlah_loop = 1;

    $sukses = 0;

    // 2. SIAPKAN BAGIAN KODE YANG TETAP (Prefix)
    // Format: [LOKASI].[KATEGORI].MTs.SB-[TAHUN].
    
    // Ubah ID jadi 2 digit (misal 1 jadi 01)
    $kd_lokasi   = sprintf("%02d", $lokasi);
    $kd_kategori = sprintf("%02d", $kategori);
    $tahun       = date('Y', strtotime($tgl_masuk));
    
    // Prefix Dasar: "05.01.MTs.SB-2025."
    $prefix_kode = $kd_lokasi . "." . $kd_kategori . ".MTs.SB-" . $tahun . ".";

    // 3. LOOPING INSERT
    for ($i = 1; $i <= $jumlah_loop; $i++) {
        
        // A. GENERATE NOMOR URUT (Cek Database Dulu)
        // Kita cari nomor terakhir YANG PREFIXNYA SAMA PERSIS
        $query_last = "SELECT kode_barang FROM aset_tetap 
                       WHERE kode_barang LIKE '$prefix_kode%' 
                       ORDER BY kode_barang DESC LIMIT 1"; // Order by string code is safe if length consistent
                       
        $result_last = mysqli_query($conn, $query_last);
        $row_last = mysqli_fetch_assoc($result_last);

        if ($row_last) {
            // Pecah string, ambil 4 digit terakhir (setelah titik terakhir)
            // Contoh: 05.01.MTs.SB-2025.0015 -> ambil 0015
            $last_arr = explode('.', $row_last['kode_barang']);
            $last_no  = (int)end($last_arr);
            $new_no   = $last_no + 1;
        } else {
            $new_no = 1;
        }

        // Gabungkan Semua: Prefix + 0001
        $kode_baru = $prefix_kode . sprintf("%04d", $new_no);


        // B. MODIFIKASI NAMA UNIT
        if ($jumlah_loop > 1) {
            $nama_final = $nama_dasar . " (Unit ke-" . $i . ")";
        } else {
            $nama_final = $nama_dasar;
        }

        // C. INSERT KE DB
        $sql = "INSERT INTO aset_tetap 
                (kode_barang, nama_barang, id_kategori, id_lokasi, kondisi, sumber_dana, harga_beli, spesifikasi, tanggal_masuk, perlu_maintenance, interval_maintenance, satuan_maintenance)
                VALUES 
                ('$kode_baru', '$nama_final', '$kategori', '$lokasi', '$kondisi', '$sumber', '$harga', '$spesifikasi', '$tgl_masuk', '$perlu_maint', '$interval', '$satuan_maint')";

        if (mysqli_query($conn, $sql)) {
            $sukses++;
        }
    }

    echo "<script>
            alert('Berhasil! $sukses aset tersimpan.\\nContoh Kode: $kode_baru');
            window.location.href = '../views/admin/aset-tetap/tambah.php'; 
          </script>";
}elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['aksi'] == 'update') {

    $id_aset    = (int)$_POST['id_aset'];
    
    // Ambil Data Form
    $raw_nama   = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $nama       = ucwords(strtolower($raw_nama)); // Rapikan nama
    
    $kategori   = $_POST['id_kategori'];
    $lokasi     = $_POST['id_lokasi'];
    $kondisi    = $_POST['kondisi'];
    $sumber     = mysqli_real_escape_string($conn, $_POST['sumber_dana']);
    $harga      = !empty($_POST['harga_beli']) ? $_POST['harga_beli'] : 0;
    $spesifikasi= mysqli_real_escape_string($conn, $_POST['spesifikasi']);
    $tgl_masuk  = $_POST['tanggal_masuk'];

    // Data Maintenance
    $perlu_maint  = isset($_POST['perlu_maintenance']) ? 1 : 0;
    $interval     = !empty($_POST['interval_maintenance']) ? $_POST['interval_maintenance'] : 0;
    $satuan_maint = $_POST['satuan_maintenance'];

    // Query Update
    $sql = "UPDATE aset_tetap SET 
            nama_barang = '$nama',
            id_kategori = '$kategori',
            id_lokasi   = '$lokasi',
            kondisi     = '$kondisi',
            sumber_dana = '$sumber',
            harga_beli  = '$harga',
            spesifikasi = '$spesifikasi',
            tanggal_masuk = '$tgl_masuk',
            perlu_maintenance = '$perlu_maint',
            interval_maintenance = '$interval',
            satuan_maintenance = '$satuan_maint'
            WHERE id_aset = $id_aset";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location.href = '../views/admin/aset-tetap/detail.php?id=$id_aset'; 
              </script>";
    } else {
        echo "Error Update: " . mysqli_error($conn);
    }
}
?>
