<?php
// File: action/download_template.php
require '../vendor/autoload.php';
require '../config/database.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$spreadsheet = new Spreadsheet();

// SHEET 1
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('INPUT DATA DISINI');

// Header
$headers = [
    'A1' => 'Nama Barang',
    'B1' => 'Jumlah (Angka)',
    'C1' => 'ID Kategori (Lihat di sheet sebelah)',
    'D1' => 'ID Lokasi (Lihat di sheet sebelah)',
    'E1' => 'Kondisi (KB/RR/RB)',
    'F1' => 'Sumber Dana',
    'G1' => 'Harga Beli (@satuan)',
    'H1' => 'Tanggal Masuk (YYYY-MM-DD)',
    'I1' => 'Spesifikasi'
];

foreach ($headers as $cell => $value) {
    $sheet->setCellValue($cell, $value);
    $sheet->getStyle($cell)->getFont()->setBold(true);
    $sheet->getStyle($cell)->getFill()
          ->setFillType(Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFD9EAD3');
    $sheet->getColumnDimension(substr($cell, 0, 1))->setAutoSize(true);
}

// Contoh Data
$sheet->setCellValue('A2', 'Kursi Siswa Besi');
$sheet->setCellValue('B2', '10'); // Contoh input 10 unit sekaligus
$sheet->setCellValue('C2', '2');
$sheet->setCellValue('D2', '3');
$sheet->setCellValue('E2', 'KB');
$sheet->setCellValue('F2', 'BOS 2024');
$sheet->setCellValue('G2', '350000');
$sheet->setCellValue('H2', date('Y-m-d'));
$sheet->setCellValue('I2', 'Merk Chitose');

// ==========================================
// SHEET 2: REFERENSI ID (KATEGORI & LOKASI)
// ==========================================
$sheet2 = $spreadsheet->createSheet();
$sheet2->setTitle('REFERENSI KODE ID'); // Nama Tab di bawah excel

// Ambil Data dari Database
$data_kategori = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori WHERE jenis_aset='tetap'");
$data_lokasi   = mysqli_query($conn, "SELECT id_lokasi, nama_lokasi FROM lokasi");

// --- A. TABEL KATEGORI (Kolom A & B) ---
$sheet2->setCellValue('A1', 'DATA KATEGORI');
$sheet2->setCellValue('A2', 'ID (Salin Angka Ini)');
$sheet2->setCellValue('B2', 'Nama Kategori');

// Styling Header Tabel Kategori
$sheet2->getStyle('A1:B2')->getFont()->setBold(true);
$sheet2->getStyle('A2:B2')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);

$baris = 3;
while($row = mysqli_fetch_assoc($data_kategori)) {
    $sheet2->setCellValue('A'.$baris, $row['id_kategori']);
    $sheet2->setCellValue('B'.$baris, $row['nama_kategori']);
    $baris++;
}
// Auto Width
$sheet2->getColumnDimension('A')->setAutoSize(true);
$sheet2->getColumnDimension('B')->setAutoSize(true);


// --- B. TABEL LOKASI (Kolom D & E) ---
// Kita beri jarak 1 kolom biar rapi
$sheet2->setCellValue('D1', 'DATA LOKASI / RUANGAN');
$sheet2->setCellValue('D2', 'ID (Salin Angka Ini)');
$sheet2->setCellValue('E2', 'Nama Ruangan');

// Styling Header Tabel Lokasi
$sheet2->getStyle('D1:E2')->getFont()->setBold(true);
$sheet2->getStyle('D2:E2')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);

$baris = 3;
while($row = mysqli_fetch_assoc($data_lokasi)) {
    $sheet2->setCellValue('D'.$baris, $row['id_lokasi']);
    $sheet2->setCellValue('E'.$baris, $row['nama_lokasi']);
    $baris++;
}
// Auto Width
$sheet2->getColumnDimension('D')->setAutoSize(true);
$sheet2->getColumnDimension('E')->setAutoSize(true);

// Kembali fokus ke Sheet 1 agar pas dibuka langsung form input
$spreadsheet->setActiveSheetIndex(0);

// Output File
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Template_Inventaris_Bulk.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>