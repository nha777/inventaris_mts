<?php
require_once '../../../config/database.php';

// 1. Query Data Utama (Tabel)
$query = "SELECT b.*, k.nama_kategori 
          FROM barang_habis_pakai b
          LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
          ORDER BY b.nama_barang ASC";
$result = mysqli_query($conn, $query);

// 2. Query Hitung Statistik (Agar Angka Card Muncul)
// Hitung Total Item
$q_total = mysqli_query($conn, "SELECT COUNT(*) as jum FROM barang_habis_pakai");
$d_total = mysqli_fetch_assoc($q_total);
$total_item = $d_total['jum'];

// Hitung Stok Menipis (< 5)
$q_low = mysqli_query($conn, "SELECT COUNT(*) as jum FROM barang_habis_pakai WHERE stok < 3");
$d_low = mysqli_fetch_assoc($q_low);
$low_stock = $d_low['jum'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Habis Pakai</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css">
    
    <link rel="stylesheet" href="../../../assets/css/style.css">

    <style>
        /* Tweak Khusus Mobile */
        .btn-xs {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            border-radius: 4px;
        }
        /* Card Statistik Abu-abu */
        .card-stat-gray {
            background-color: #6c757d; /* Abu-abu Bootstrap */
            color: white;
            border: none;
        }
        .card-stat-gray .icon-box {
            background-color: rgba(255,255,255,0.2); /* Putih transparan */
            color: white;
        }
    </style>
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>

    <div class="container pb-5">
        
        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="card card-stat-gray shadow-sm h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-1 opacity-75 small text-uppercase">Total Item</h6>
                            <div class="fs-3 fw-bold"><?= $total_item ?></div>
                        </div>
                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-cubes fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-stat-gray shadow-sm h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-1 opacity-75 small text-uppercase">Stok Menipis</h6>
                            <div class="fs-3 fw-bold"><?= $low_stock ?></div>
                        </div>
                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-exclamation-triangle fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="fas fa-layer-group text-secondary"></i> 
                    <span class="d-none d-sm-inline">Daftar Stok Barang</span>
                    <span class="d-inline d-sm-none">Stok Barang</span> </h5>
                
                <div class="d-flex gap-2">
                    <a href="transaksi.php?jenis=masuk" class="btn btn-dark btn-sm fw-bold" title="Barang Masuk">
                        <i class="fas fa-arrow-down"></i> 
                        <span class="d-none d-md-inline ms-1">Masuk</span>
                    </a>
                    <a href="transaksi.php?jenis=keluar" class="btn btn-outline-dark btn-sm fw-bold" title="Barang Keluar">
                        <i class="fas fa-arrow-up"></i> 
                        <span class="d-none d-md-inline ms-1">Keluar</span>
                    </a>
                    <a href="tambah.php" class="btn btn-success btn-sm fw-bold" title="Item Baru">
                        <i class="fas fa-plus"></i> 
                        <span class="d-none d-md-inline ms-1">Baru</span>
                    </a>
                </div>
            </div>

            <div class="card-body p-0">
                <table id="tabelStok" class="table table-striped table-hover dt-responsive w-100" style="margin-top: 0 !important; border-bottom: none;">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th data-priority="1">Nama Barang</th>
                            <th class="text-center">Stok</th>
                            <th>Satuan</th>
                            <th>Kategori</th>
                            <th class="text-end" data-priority="2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        while($row = mysqli_fetch_assoc($result)): 
                            $stok = $row['stok'];
                            // Logika Warna Stok (Tetap ada visual warning di tabel)
                            $badge_class = 'bg-success'; // Default Hijau
                            if($stok == 0) $badge_class = 'bg-danger'; // Merah
                            elseif($stok < 2) $badge_class = 'bg-warning text-dark'; // Kuning
                        ?>
                        <tr>
                            <td class="align-middle text-center fw-bold"><?= $no++ ?></td>
                            <td class="align-middle">
                                <div class="fw-bold text-dark"><?= $row['nama_barang'] ?></div>
                            </td>
                            <td class="align-middle text-center">
                                <span class="badge <?= $badge_class ?> rounded-pill px-3">
                                    <?= $stok ?>
                                </span>
                            </td>
                            <td class="align-middle"><?= $row['satuan'] ?></td>
                            <td class="align-middle">
                                <span class="badge bg-light text-secondary border"><?= $row['nama_kategori'] ?></span>
                            </td>
                            <td class="align-middle text-end">
                                <div class="btn-group" role="group">
                                    <a href="riwayat.php?id=<?= $row['id_barang'] ?>" class="btn btn-xs btn-outline-secondary" title="Riwayat">
                                        <i class="fas fa-history"></i>
                                    </a>
                                    <a href="edit.php?id=<?= $row['id_barang'] ?>" class="btn btn-xs btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="../../../action/hapus_bhp.php?id=<?= $row['id_barang'] ?>" 
                                       class="btn btn-xs btn-outline-danger"
                                       onclick="return confirm('Hapus barang ini? Riwayat stok juga akan hilang.');" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tabelStok').DataTable({
                responsive: {
                    details: {
                        type: 'column',
                        target: 0 // Tombol (+) di kolom No
                    }
                },
                columnDefs: [
                    { className: 'dtr-control', orderable: false, targets: 0 },
                    { orderable: false, targets: -1 } // Matikan sort kolom Aksi
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json',
                    search: "",
                    searchPlaceholder: "Cari..."
                }
            });
        });
    </script>
</body>
</html>
