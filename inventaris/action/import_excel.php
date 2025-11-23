<?php
// File: action/import_excel.php
require '../config/database.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file_excel'])) {
    
    // ... (Validasi file tetap sama) ...
    $file_mimes = ['application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];

    if (isset($_FILES['file_excel']['name']) && in_array($_FILES['file_excel']['type'], $file_mimes)) {

        $arr_file = explode('.', $_FILES['file_excel']['name']);
        $extension = end($arr_file);
        $reader = ('csv' == $extension) ? IOFactory::createReader('Csv') : IOFactory::createReader('Xlsx');

        $spreadsheet = $reader->load($_FILES['file_excel']['tmp_name']);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();

        $jumlah_sukses = 0;
        $jumlah_gagal  = 0;

        // Loop data dari baris ke-2 (Index 1)
        for ($i = 1; $i < count($sheetData); $i++) {
            // ... (Di dalam loop for) ...
            
            $kd_lokasi   = sprintf("%02d", $id_lokasi);
            $kd_kategori = sprintf("%02d", $id_kategori);
            $tahun       = date('Y', strtotime($tgl_masuk));
            
            // Prefix: "02.01.MTs.SB-2024."
            $prefix_kode = $kd_lokasi . "." . $kd_kategori . ".MTs.SB-" . $tahun . ".";

            // Cek nomor terakhir untuk prefix ini
            $query_last = "SELECT kode_barang FROM aset_tetap 
                           WHERE kode_barang LIKE '$prefix_kode%' 
                           ORDER BY kode_barang DESC LIMIT 1";
                           
            $result_last = mysqli_query($conn, $query_last);
            $row_last = mysqli_fetch_assoc($result_last);

            if ($row_last) {
                $last_arr = explode('.', $row_last['kode_barang']);
                $last_no  = (int)end($last_arr);
                $new_no   = $last_no + 1;
            } else {
                $new_no = 1;
            }
            
            $kode_baru = $prefix_kode . sprintf("%04d", $new_no);

                // C. Insert
                $sql = "INSERT INTO aset_tetap 
                        (kode_barang, nama_barang, id_kategori, id_lokasi, kondisi, sumber_dana, harga_beli, spesifikasi, tanggal_masuk)
                        VALUES 
                        ('$kode_baru', '$nama_final', '$id_kategori', '$id_lokasi', '$kondisi', '$sumber', '$harga', '$spek', '$tgl_masuk')";

                if(mysqli_query($conn, $sql)) {
                    $jumlah_sukses++;
                } else {
                    $jumlah_gagal++;
                }
            } // End Loop Quantity
        } // End Loop Baris Excel

        echo "<script>
                alert('Import Selesai! Sukses: $jumlah_sukses item, Gagal: $jumlah_gagal item.');
                window.location.href = '../views/admin/aset-tetap/tambah.php';
              </script>";

    } else {
        echo "<script>alert('Format file salah!'); window.history.back();</script>";
    }
?>