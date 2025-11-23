<?php
require_once '../../../config/database.php';

// 1. DATA REFERENSI DROPDOWN
$lokasi   = mysqli_query($conn, "SELECT * FROM lokasi");
$kategori = mysqli_query($conn, "SELECT * FROM kategori WHERE jenis_aset = 'tetap'");

// 2. LOGIKA AUTOCOMPLETE PINTAR (NAMA BARANG)
// Kita ambil semua nama, lalu kita bersihkan embel-embel "(Unit ke-X)" agar sarannya bersih
$query_nama = mysqli_query($conn, "SELECT DISTINCT nama_barang FROM aset_tetap");
$array_saran_nama = [];

while($row = mysqli_fetch_assoc($query_nama)) {
    // Hapus teks " (Unit ke-angka)" menggunakan Regex
    $nama_bersih = preg_replace('/\s\(Unit ke-\d+\)/', '', $row['nama_barang']);
    $array_saran_nama[] = $nama_bersih;
}
// Hapus duplikat setelah dibersihkan & urutkan abjad
$saran_nama_unik = array_unique($array_saran_nama);
sort($saran_nama_unik);

// 3. LOGIKA AUTOCOMPLETE SUMBER DANA
$query_sumber = mysqli_query($conn, "SELECT DISTINCT sumber_dana FROM aset_tetap WHERE sumber_dana IS NOT NULL AND sumber_dana != '' ORDER BY sumber_dana ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Barang Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                
                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold text-success" id="manual-tab" data-bs-toggle="tab" data-bs-target="#manual" type="button">
                            <i class="fas fa-keyboard me-2"></i>Input Manual
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold text-primary" id="import-tab" data-bs-toggle="tab" data-bs-target="#import" type="button">
                            <i class="fas fa-file-excel me-2"></i>Import Excel
                        </button>
                    </li>
                </ul>

                <div class="tab-content card shadow-sm">
                    
                    <div class="tab-pane fade show active" id="manual">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-bold text-success">Inventaris Barang Masuk</h5>
                        </div>
                        <div class="card-body">
                            
                            <form action="../../../action/process_aset.php" method="POST">
                                <input type="hidden" name="aksi" value="tambah">

                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label class="form-label fw-bold">Nama Barang</label>
                                        
                                        <input type="text" name="nama_barang" class="form-control" placeholder="Ketik nama barang..." list="list_nama_barang" required autocomplete="off">
                                        
                                        <datalist id="list_nama_barang">
                                            <?php foreach($saran_nama_unik as $saran): ?>
                                                <option value="<?= $saran ?>">
                                            <?php endforeach; ?>
                                        </datalist>
                                        
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold text-primary">Jumlah Aset (Unit)</label>
                                        <input type="number" name="jumlah_input" class="form-control border-primary fw-bold" value="1" min="1" required>
                                       
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Tanggal Masuk</label>
                                        <input type="date" name="tanggal_masuk" class="form-control" required value="<?= date('Y-m-d') ?>">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Kategori</label>
                                        <select name="id_kategori" class="form-select" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            <?php 
                                            // Reset pointer kategori karena dipake di tab sebelah juga
                                            mysqli_data_seek($kategori, 0);
                                            while($k = mysqli_fetch_assoc($kategori)): ?>
                                                <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Lokasi Penempatan</label>
                                        <select name="id_lokasi" class="form-select" required>
                                            <option value="">-- Pilih Ruangan --</option>
                                            <?php 
                                            mysqli_data_seek($lokasi, 0);
                                            while($l = mysqli_fetch_assoc($lokasi)): ?>
                                                <option value="<?= $l['id_lokasi'] ?>"><?= $l['nama_lokasi'] ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Kondisi Awal</label>
                                        <select name="kondisi" class="form-select bg-light">
                                            <option value="KB">Baik (KB)</option>
                                            <option value="RR">Rusak Ringan (RR)</option>
                                            <option value="RB">Rusak Berat (RB)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Sumber Dana</label>
                                        
                                        <input type="text" name="sumber_dana" class="form-control" placeholder="Misal: BOS 2024" list="list_sumber_dana">
                                        
                                        <datalist id="list_sumber_dana">
                                            <?php while($src = mysqli_fetch_assoc($query_sumber)): ?>
                                                <option value="<?= $src['sumber_dana'] ?>">
                                            <?php endwhile; ?>
                                        </datalist>
                                        
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Harga Beli (@Satuan)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="harga_beli" class="form-control" placeholder="Contoh: 50000" min="0">
                                        </div>
                                        <div class="form-text small text-muted">*Isi harga untuk <b>1 unit</b>.</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Spesifikasi / Deskripsi</label>
                                    <textarea name="spesifikasi" class="form-control" rows="2" placeholder="Warna, No Seri, Merk, dll..."></textarea>
                                </div>

                                <div class="mt-3 ps-4 border-start border-3 border-warning">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" value="1" name="perlu_maintenance" id="cekMain">
                                        <label class="form-check-label fw-bold" for="cekMain">
                                            Aktifkan Pengingat Maintenance?
                                        </label>
                                    </div>
                                    
                                    <div id="boxInterval" style="display:none;">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">Setiap</span>
                                            <input type="number" name="interval_maintenance" class="form-control text-center" placeholder="1" min="1" style="max-width: 80px;">
                                            <select name="satuan_maintenance" class="form-select bg-light fw-bold">
                                                <option value="minggu">Minggu</option>
                                                <option value="bulan" selected>Bulan</option>
                                            </select>
                                            <span class="input-group-text bg-white">Sekali</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-success btn-lg fw-bold"><i class="fas fa-save me-2"></i>SIMPAN DATA</button>
                                </div>
                            </form>

                        </div>
                    </div>

                    <div class="tab-pane fade" id="import">
                        <div class="card-body">
                            <div class="alert alert-info">Gunakan fitur Import Excel yang sudah dibuat sebelumnya di sini.</div>
                             <a href="../../../action/download_template.php" class="btn btn-warning btn-sm mb-3 w-100 fw-bold">
                                <i class="fas fa-download me-2"></i>DOWNLOAD TEMPLATE.XLSX
                            </a>
                            <form action="../../../action/import_excel.php" method="POST" enctype="multipart/form-data" class="border p-3 rounded bg-light">
                                <label class="form-label fw-bold">Pilih File Excel (.xlsx)</label>
                                <input type="file" name="file_excel" class="form-control mb-3" required accept=".xlsx, .xls">
                                <button type="submit" class="btn btn-primary w-100 fw-bold">
                                    <i class="fas fa-upload me-2"></i>UPLOAD & PROSES
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        // Script Toggle Maintenance
        document.getElementById('cekMain').addEventListener('change', function() {
            const box = document.getElementById('boxInterval');
            box.style.display = this.checked ? 'block' : 'none';
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
