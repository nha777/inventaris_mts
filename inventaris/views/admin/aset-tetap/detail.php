<?php
require_once '../../../config/database.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='index.php';</script>";
    exit;
}

$id = (int)$_GET['id'];

// 1. QUERY UTAMA (DATA ASET)
$query = "SELECT a.*, k.nama_kategori, l.nama_lokasi 
          FROM aset_tetap a
          LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
          LEFT JOIN lokasi l ON a.id_lokasi = l.id_lokasi
          WHERE a.id_aset = $id";
$result = mysqli_query($conn, $query);
$data   = mysqli_fetch_assoc($result);

if (!$data) { echo "Data aset tidak ditemukan."; exit; }

// 2. QUERY RIWAYAT MAINTENANCE (DATA REAL)
// Kita ambil data dari tabel riwayat_maintenance
$query_hist = "SELECT * FROM riwayat_maintenance WHERE id_aset = $id ORDER BY tgl_maintenance DESC";
$hist_result = mysqli_query($conn, $query_hist);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aset - <?= $data['nama_barang'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>

    <div class="container pb-5">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-box fa-3x text-secondary"></i>
                        </div>
                        
                        <h5 class="fw-bold text-success mb-1"><?= $data['nama_barang'] ?></h5>
                        <div class="text-code mb-3 fs-6"><?= $data['kode_barang'] ?></div>

                        <span class="badge rounded-pill px-3 py-2 mb-3 fs-6
                            <?= ($data['kondisi'] == 'KB') ? 'bg-success' : (($data['kondisi'] == 'RR') ? 'bg-warning text-dark' : 'bg-danger') ?>">
                            <?= $data['kondisi'] == 'KB' ? 'Kondisi Baik' : ($data['kondisi'] == 'RR' ? 'Rusak Ringan' : 'Rusak Berat') ?>
                        </span>

                        <div class="d-grid gap-2">
                            <a href="petunjuk.php?id=<?= $data['id_aset'] ?>" class="btn btn-info text-white fw-bold">
                                <i class="fas fa-book-reader me-2"></i>Cara Pemakaian
                            </a>

                            <a href="edit.php?id=<?= $data['id_aset'] ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit me-2"></i>Edit Data</a>
                            <a href="cetak_qr.php?id=<?= $data['id_aset'] ?>" target="_blank" class="btn btn-outline-dark btn-sm"><i class="fas fa-print me-2"></i>Cetak Label</a>
							<a href="../../../action/hapus_aset.php?id=<?= $data['id_aset'] ?>" 
       class="btn btn-danger fw-bold mt-2"
       onclick="return confirm('YAKIN INGIN MENGHAPUS?\n\nData aset ini beserta seluruh riwayat maintenance-nya akan hilang permanen.');">
       <i class="fas fa-trash-alt me-2"></i>Hapus Aset
    </a>
						</div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white fw-bold text-success">
                        <i class="fas fa-list me-2"></i>Informasi Detail
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="small text-muted fw-bold">Lokasi Ruangan</label>
                                <div class="fs-5 text-dark"><i class="fas fa-map-marker-alt me-2 text-danger"></i><?= $data['nama_lokasi'] ?></div>
                            </div>
                            <div class="col-sm-6">
                                <label class="small text-muted fw-bold">Kategori</label>
                                <div class="fs-5 text-dark"><?= $data['nama_kategori'] ?></div>
                            </div>
                            <div class="col-sm-6">
                                <label class="small text-muted fw-bold">Tanggal Masuk</label>
                                <div><?= date('d F Y', strtotime($data['tanggal_masuk'])) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <label class="small text-muted fw-bold">Harga Beli</label>
                                <div>Rp <?= number_format($data['harga_beli'], 0, ',', '.') ?></div>
                            </div>
                            <div class="col-12">
                                <label class="small text-muted fw-bold">Spesifikasi</label>
                                <div class="p-2 bg-light rounded border">
                                    <?= $data['spesifikasi'] ?: '-' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold text-primary d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-history me-2"></i>Riwayat Maintenance</span>
                        <a href="maintenance.php?id=<?= $data['id_aset'] ?>" class="btn btn-sm btn-primary">
        <i class="fas fa-plus me-1"></i>Lapor Servis
    </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Aktivitas / Perbaikan</th>
                                        <th>Biaya</th>
                                        <th>Pelaksana</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(mysqli_num_rows($hist_result) > 0): ?>
                                        <?php while($h = mysqli_fetch_assoc($hist_result)): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($h['tgl_maintenance'])) ?></td>
                                            <td><?= $h['deskripsi_kegiatan'] ?></td>
                                            <td>Rp <?= number_format($h['biaya'],0,',','.') ?></td>
                                            <td><small class="text-muted"><?= $h['pelaksana'] ?></small></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                <i class="fas fa-clipboard-check fa-2x mb-2 opacity-25"></i><br>
                                                Belum ada riwayat maintenance.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
