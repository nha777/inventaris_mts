<?php
require_once '../../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

// 1. Ambil Info Barang Utama
$query_barang = mysqli_query($conn, "SELECT * FROM barang_habis_pakai WHERE id_barang = $id");
$barang = mysqli_fetch_assoc($query_barang);

if (!$barang) { die("Barang tidak ditemukan."); }

// 2. Ambil Riwayat Mutasi (Join dengan tabel Users biar tau siapa admin yang input)
$query_history = "SELECT r.*, u.nama_lengkap 
                  FROM riwayat_stok r
                  LEFT JOIN users u ON r.id_user = u.id_user
                  WHERE r.id_barang = $id 
                  ORDER BY r.tgl_mutasi DESC, r.id_mutasi DESC";
$result = mysqli_query($conn, $query_history);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Kartu Stok - <?= $barang['nama_barang'] ?></title>
    
</head>

<body class="bg-light">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/style.css">
    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>
    <div class="container py-4 pb-5">
        
        <div class="row justify-content-center">
            <div class="col-md-10">
                
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center p-4">
                        <div>
                            <h5 class="fw-bold text-secondary mb-1">ITEM:</h5>
                            <h3 class="fw-bold text-dark mb-0"><?= $barang['nama_barang'] ?></h3>
                            <small class="text-muted">Satuan: <?= $barang['satuan'] ?></small>
                        </div>
                        <div class="text-end">
                            <small class="fw-bold text-muted">SISA STOK</small>
                            <div class="display-4 fw-bold <?= $barang['stok'] < 5 ? 'text-danger' : 'text-success' ?>">
                                <?= $barang['stok'] ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-history me-2"></i>Riwayat Pergerakan Barang</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Tanggal</th>
                                        <th class="text-center">Jenis</th>
                                        <th class="text-center">Jumlah</th>
                                        <th>Keterangan / Penerima</th>
                                        <th>Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(mysqli_num_rows($result) > 0): ?>
                                        <?php while($row = mysqli_fetch_assoc($result)): 
                                            $is_masuk = ($row['jenis_mutasi'] == 'masuk');
                                        ?>
                                        <tr>
                                            <td class="ps-4 text-nowrap">
                                                <strong><?= date('d/m/Y', strtotime($row['tgl_mutasi'])) ?></strong>
                                                <div class="small text-muted"><?= date('H:i', strtotime($row['tgl_mutasi'])) ?></div>
                                            </td>
                                            <td class="text-center">
                                                <?php if($is_masuk): ?>
                                                    <span class="badge bg-primary rounded-pill px-3">
                                                        <i class="fas fa-arrow-down me-1"></i>MASUK
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger rounded-pill px-3">
                                                        <i class="fas fa-arrow-up me-1"></i>KELUAR
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center fw-bold fs-5 <?= $is_masuk ? 'text-primary' : 'text-danger' ?>">
                                                <?= $is_masuk ? '+' : '-' ?><?= $row['jumlah'] ?>
                                            </td>
                                            <td>
                                                <?= $row['keterangan'] ?>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <i class="fas fa-user-circle me-1"></i><?= $row['nama_lengkap'] ?: 'Admin' ?>
                                                </small>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i><br>
                                                Belum ada transaksi untuk barang ini.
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

</body>
</html>
