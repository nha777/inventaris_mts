<?php
require_once '../../../config/database.php';
require_once '../../../vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter; // Tetap pakai SVG biar tajam
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;

// Cek apakah ada ID yang dipilih
if (!isset($_POST['ids'])) {
    echo "<script>alert('Pilih minimal satu barang!'); window.close();</script>";
    exit;
}

$ids = $_POST['ids']; // Array ID
$id_list = implode(",", array_map('intval', $ids)); // Ubah jadi string "1,2,3" aman

// Ambil semua data sekaligus
$query = mysqli_query($conn, "SELECT * FROM aset_tetap WHERE id_aset IN ($id_list)");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cetak Masal QR Code</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@700&family=Oswald:wght@500&display=swap" rel="stylesheet">
    <style>
        /* CSS Layout Grid untuk Hemat Kertas */
        body {
            font-family: 'Oswald', sans-serif;
            background: #eee;
            margin: 0;
            padding: 20px;
        }
        
        /* Wadah Utama Kertas A4 */
        .page-container {
            background: white;
            width: 21cm; /* Lebar A4 */
            min-height: 29.7cm;
            margin: 0 auto;
            padding: 1cm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: flex;
            flex-wrap: wrap; /* Agar turun ke bawah kalau penuh */
            align-content: flex-start;
            gap: 10px; /* Jarak antar stiker */
        }

        /* Desain Stiker (Sama seperti sebelumnya, cuma tambah float) */
        .sticker {
            width: 6cm;
            height: 4cm;
            border: 2px solid #000;
            padding: 5px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            position: relative;
            box-sizing: border-box;
            /* PENTING: Agar tidak terpotong saat pindah halaman */
            page-break-inside: avoid; 
        }

        /* ... (Copy CSS Header, QR-Img, Code-Text, dll dari file cetak_qr.php sebelumnya kesini) ... */
        .header { font-size: 10pt; font-weight: bold; border-bottom: 2px solid #000; width: 100%; text-align: center; }
        .qr-img { width: 1.8cm; height: 1.8cm; }
        .code-text { font-family: 'JetBrains Mono'; font-size: 9pt; background: #000; color: #fff; padding: 2px 4px; }
        .nama-barang { font-size: 8pt; text-align: center; white-space: nowrap; overflow: hidden; width: 100%; }
        .audit-box { display: flex; width: 100%; border-top: 1px solid #000; }
        .audit-item { flex: 1; font-size: 7pt; text-align: center; border-right: 1px solid #000; }
        .audit-item:last-child { border-right: none; }
        .box-manual { display: inline-block; width: 8px; height: 8px; border: 1px solid #000; margin-right: 2px; }

        @media print {
            body { background: none; padding: 0; }
            .page-container { box-shadow: none; margin: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="page-container">
        <?php while($data = mysqli_fetch_assoc($query)): 
            // GENERATE QR DALAM LOOP
            $qrCode = new QrCode(
                data: $data['kode_barang'],
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 300,
                margin: 10,
                roundBlockSizeMode: RoundBlockSizeMode::Margin
            );
            $writer = new SvgWriter();
            $uri = $writer->write($qrCode)->getDataUri();
        ?>
            <div class="sticker">
                <div class="header">INVENTARIS MTs SB</div>
                <img src="<?= $uri ?>" class="qr-img">
                <div class="code-text"><?= $data['kode_barang'] ?></div>
                <div class="nama-barang"><?= strtoupper($data['nama_barang']) ?></div>
                <div class="audit-box">
                    <div class="audit-item"><span class="box-manual"></span>KB</div>
                    <div class="audit-item"><span class="box-manual"></span>RR</div>
                    <div class="audit-item"><span class="box-manual"></span>RB</div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
