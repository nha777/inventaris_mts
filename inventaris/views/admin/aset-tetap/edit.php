<?php
require_once '../../../config/database.php';

// 1. Cek ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

// 2. Ambil Data Lama
$query = mysqli_query($conn, "SELECT * FROM aset_tetap WHERE id_aset = $id");
$data  = mysqli_fetch_assoc($query);

if (!$data) { die("Data tidak ditemukan."); }

// 3. Ambil Data Referensi Dropdown
$lokasi   = mysqli_query($conn, "SELECT * FROM lokasi");
$kategori = mysqli_query($conn, "SELECT * FROM kategori WHERE jenis_aset = 'tetap'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aset - <?= $data['nama_barang'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>
<body class="bg-light">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>      
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="../../../assets/css/style.css">
    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>
    
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        
                        <form action="../../../action/process_aset.php" method="POST">
                            <input type="hidden" name="aksi" value="update">
                            <input type="hidden" name="id_aset" value="<?= $data['id_aset'] ?>">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kode Barang (Tidak bisa diubah)</label>
                                <input type="text" class="form-control bg-light text-code" value="<?= $data['kode_barang'] ?>" readonly>
                                <div class="form-text text-muted">Kode barang bersifat permanen untuk menjaga validitas QR Code.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang'] ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Kategori</label>
                                    <select name="id_kategori" class="form-select" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php while($k = mysqli_fetch_assoc($kategori)): ?>
                                            <option value="<?= $k['id_kategori'] ?>" <?= ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : '' ?>>
                                                <?= $k['nama_kategori'] ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Lokasi Penempatan</label>
                                    <select name="id_lokasi" class="form-select" required>
                                        <option value="">-- Pilih Ruangan --</option>
                                        <?php while($l = mysqli_fetch_assoc($lokasi)): ?>
                                            <option value="<?= $l['id_lokasi'] ?>" <?= ($l['id_lokasi'] == $data['id_lokasi']) ? 'selected' : '' ?>>
                                                <?= $l['nama_lokasi'] ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Kondisi Saat Ini</label>
                                    <select name="kondisi" class="form-select">
                                        <option value="KB" <?= ($data['kondisi'] == 'KB') ? 'selected' : '' ?>>Baik (KB)</option>
                                        <option value="RR" <?= ($data['kondisi'] == 'RR') ? 'selected' : '' ?>>Rusak Ringan (RR)</option>
                                        <option value="RB" <?= ($data['kondisi'] == 'RB') ? 'selected' : '' ?>>Rusak Berat (RB)</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Sumber Dana</label>
                                    <input type="text" name="sumber_dana" class="form-control" value="<?= $data['sumber_dana'] ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Harga Beli</label>
                                    <input type="number" name="harga_beli" class="form-control" value="<?= $data['harga_beli'] ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tanggal Masuk</label>
                                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= $data['tanggal_masuk'] ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Spesifikasi</label>
                                    <textarea name="spesifikasi" class="form-control" rows="1"><?= $data['spesifikasi'] ?></textarea>
                                </div>
                            </div>

                            <div class="mt-3 ps-4 border-start border-3 border-warning bg-light p-2 rounded">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="1" name="perlu_maintenance" id="cekMain" <?= ($data['perlu_maintenance'] == 1) ? 'checked' : '' ?>>
                                    <label class="form-check-label fw-bold" for="cekMain">
                                        Aktifkan Pengingat Maintenance
                                    </label>
                                </div>
                                
                                <div id="boxInterval" style="display: <?= ($data['perlu_maintenance'] == 1) ? 'block' : 'none' ?>;">
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0">Setiap</span>
                                        <input type="number" name="interval_maintenance" class="form-control text-center" value="<?= $data['interval_maintenance'] ?>" placeholder="1">
                                        <select name="satuan_maintenance" class="form-select fw-bold">
                                            <option value="minggu" <?= ($data['satuan_maintenance'] == 'minggu') ? 'selected' : '' ?>>Minggu</option>
                                            <option value="bulan" <?= ($data['satuan_maintenance'] == 'bulan') ? 'selected' : '' ?>>Bulan</option>
                                        </select>
                                        <span class="input-group-text bg-white">Sekali</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-warning btn-lg fw-bold shadow-sm"><i class="fas fa-save me-2"></i>UPDATE PERUBAHAN</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Script Toggle Maintenance (Sama kayak di tambah.php)
        document.getElementById('cekMain').addEventListener('change', function() {
            document.getElementById('boxInterval').style.display = this.checked ? 'block' : 'none';
        });
    </script>
</body>
</html>
