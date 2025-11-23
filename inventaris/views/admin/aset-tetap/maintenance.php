<?php
require_once '../../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM aset_tetap WHERE id_aset = $id");
$data  = mysqli_fetch_assoc($query);

if (!$data) { die("Data tidak ditemukan."); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Servis - <?= $data['nama_barang'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        
                        <div class="alert alert-primary d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <strong>Melaporkan servis untuk:</strong><br>
                                <?= $data['nama_barang'] ?> <span class="badge bg-dark ms-1"><?= $data['kode_barang'] ?></span>
                            </div>
                        </div>

                        <form action="../../../action/process_maintenance.php" method="POST">
                            <input type="hidden" name="id_aset" value="<?= $id ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tanggal Pengerjaan</label>
                                    <input type="date" name="tgl_maintenance" class="form-control" required value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Pelaksana / Teknisi</label>
                                    <input type="text" name="pelaksana" class="form-control" placeholder="Misal: Pak Abrori" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi Kegiatan</label>
                                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan apa yang diperbaiki atau diganti..." required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Biaya Servis (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="biaya" class="form-control" placeholder="0" value="0">
                                </div>
                                <div class="form-text">Isi 0 jika perbaikan mandiri tanpa biaya.</div>
                            </div>

                            <hr>

                            <div class="mb-3 bg-warning-subtle p-3 rounded border border-warning">
                                <label class="form-label fw-bold text-dark">Status Barang Setelah Servis?</label>
                                <div class="form-text text-muted mb-2">Biasanya setelah diservis kondisi barang kembali baik.</div>
                                
                                <select name="kondisi_akhir" class="form-select fw-bold">
                                    <option value="KB" selected>✅ Kembali Baik (KB)</option>
                                    <option value="RR">⚠️ Masih Rusak Ringan (RR)</option>
                                    <option value="RB">⛔ Gagal Servis / Rusak Berat (RB)</option>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                    <i class="fas fa-save me-2"></i>SIMPAN LAPORAN
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
