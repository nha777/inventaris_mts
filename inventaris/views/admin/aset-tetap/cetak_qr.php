<?php
require_once '../../../config/database.php';
require_once '../../../vendor/autoload.php'; 

// Import Namespace KHUSUS Versi 6.x
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter; // GANTI KE SVG (Biar tidak butuh GD Library)
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;

// 1. Ambil ID dari URL
if (!isset($_GET['id'])) {
    die("ID Barang tidak ditemukan.");
}

$id = (int)$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM aset_tetap WHERE id_aset = $id");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan.");
}

$kode_barang = $data['kode_barang'];
$qr_uri = "";

// 2. GENERATE QR CODE (PAKAI SVG WRITER)
try {
    // A. Setup QR Code
    $qrCode = new QrCode(
        data: $kode_barang,
        encoding: new Encoding('UTF-8'),
        errorCorrectionLevel: ErrorCorrectionLevel::High,
        size: 300,
        margin: 10,
        roundBlockSizeMode: RoundBlockSizeMode::Margin
    );

    // B. Setup Writer (Ganti PngWriter jadi SvgWriter)
    $writer = new SvgWriter();
    
    // C. Render Gambar
    $result = $writer->write($qrCode);
    
    // D. Ambil Data URI (Formatnya akan jadi data:image/svg+xml;base64,...)
    $qr_uri = $result->getDataUri();
    
} catch (Exception $e) {
    die("Gagal generate QR: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Label - <?= $kode_barang ?></title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@700&family=Oswald:wght@500&display=swap" rel="stylesheet">
    
    <style>
        /* --- STYLE CSS LABEL --- */
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-print-color-adjust: exact; }
        
        body {
            background: #eee; 
            font-family: 'Oswald', sans-serif;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }

        @media print {
            body { background: none; padding: 0; margin: 0; }
            .sticker { box-shadow: none; border: 1px solid #000; page-break-inside: avoid; }
        }

        .sticker {
            width: 5cm;
            height: 5cm;
            background: white;
            border: 2px solid #000;
            padding: 5px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            position: relative;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .header {
            font-size: 10pt;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #000;
            width: 100%;
            text-align: center;
            padding-bottom: 2px;
            margin-bottom: 2px;
            letter-spacing: 1px;
        }

        .qr-img {
            width: 1.8cm;
            height: 1.8cm;
        }

        .code-text {
            font-family: 'JetBrains Mono', monospace;
            font-size: 9pt;
            font-weight: bold;
            margin: 2px 0;
            background: #000;
            color: #fff;
            padding: 1px 4px;
            border-radius: 2px;
        }

        .nama-barang {
            font-size: 7pt;
            text-align: center;
            line-height: 1;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .audit-box {
            display: flex;
            width: 100%;
            border-top: 1px solid #000;
            margin-top: 2px;
        }

        .audit-item {
            flex: 1;
            font-size: 7pt;
            text-align: center;
            border-right: 1px solid #000;
            padding: 2px 0;
        }
        .audit-item:last-child { border-right: none; }

        .box-manual {
            display: inline-block;
            width: 8px;
            height: 8px;
            border: 1px solid #000;
            margin-right: 2px;
        }
    </style>
</head>
<body>

    <div class="sticker">
        <div class="header">INVENTARIS MTs SB</div>
        
        <img src="<?= $qr_uri ?>" class="qr-img" alt="QR Code">
        
        <div class="code-text"><?= $kode_barang ?></div>
        <div class="nama-barang"><?= strtoupper($data['nama_barang']) ?></div>
        
        <div class="audit-box">
            <div class="audit-item"><span class="box-manual"></span>KB</div>
            <div class="audit-item"><span class="box-manual"></span>RR</div>
            <div class="audit-item"><span class="box-manual"></span>RB</div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
