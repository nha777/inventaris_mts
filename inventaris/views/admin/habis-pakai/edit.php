<?php
require_once '../../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

// 1. Ambil Data Barang Lama
$query = mysqli_query($conn, "SELECT * FROM barang_habis_pakai WHERE id_barang = $id");
$data  = mysqli_fetch_assoc($query);

if (!$data) { die("Data tidak ditemukan."); }

// 2. Ambil Kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori WHERE jenis_aset = 'habis_pakai'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Edit Item - <?= $data['nama_barang'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>
<body class="bg-light">
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>
    <div class="container py-3 pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card shadow-sm border-0">
                    <div class="card-body p-3">
                        
                        <form action="../../../action/process_bhp.php" method="POST">
                            <input type="hidden" name="aksi" value="update">
                            <input type="hidden" name="id_barang" value="<?= $data['id_barang'] ?>">

                            <div class="row g-3">
                                
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted">NAMA BARANG / ATK</label>
                                    <input type="text" name="nama_barang" class="form-control form-control-lg" value="<?= $data['nama_barang'] ?>" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold small text-muted">KATEGORI</label>
                                    <select name="id_kategori" class="form-select form-select-lg" required>
                                        <option value="">-- Pilih --</option>
                                        <?php while($k = mysqli_fetch_assoc($kategori)): ?>
                                            <option value="<?= $k['id_kategori'] ?>" <?= ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : '' ?>>
                                                <?= $k['nama_kategori'] ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="col-6 col-md-3">
                                    <label class="form-label fw-bold small text-muted">SATUAN</label>
                                    <input type="text" name="satuan" class="form-control form-control-lg" list="list_satuan" value="<?= $data['satuan'] ?>" required>
                                    <datalist id="list_satuan">
                                        <option value="Pcs"><option value="Box"><option value="Rim"><option value="Pack">
                                    </datalist>
                                </div>

                                <div class="col-6 col-md-3">
                                    <label class="form-label fw-bold small text-muted">HARGA</label>
                                    <input type="number" name="harga_satuan" class="form-control form-control-lg" value="<?= $data['harga_satuan'] ?>">
                                </div>

                                <div class="col-12">
                                    <div class="bg-light p-3 rounded border">
                                        <label class="form-label fw-bold text-muted small">STOK SAAT INI (Tidak Bisa Diedit)</label>
                                        <div class="input-group input-group-lg">
                                            <input type="text" class="form-control fw-bold text-dark" value="<?= $data['stok'] ?>" readonly>
                                            <span class="input-group-text bg-secondary text-white"><i class="fas fa-lock"></i></span>
                                        </div>
                                        <div class="form-text small mt-1">
                                            <i class="fas fa-info-circle me-1"></i>Untuk ubah stok, gunakan menu <b>Barang Masuk/Keluar</b> agar tercatat di riwayat.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                                        SIMPAN PERUBAHAN
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
