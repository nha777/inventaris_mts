<?php
require_once '../../config/database.php';

// --- 1. QUERY STATISTIK ASET TETAP ---
$q_aset = mysqli_query($conn, "SELECT COUNT(*) as total, SUM(harga_beli) as nilai_aset FROM aset_tetap");
$d_aset = mysqli_fetch_assoc($q_aset);

$q_rusak = mysqli_query($conn, "SELECT COUNT(*) as total FROM aset_tetap WHERE kondisi IN ('RR', 'RB')");
$d_rusak = mysqli_fetch_assoc($q_rusak);

// --- 2. QUERY BARANG HABIS PAKAI ---
$q_bhp = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang_habis_pakai");
$d_bhp = mysqli_fetch_assoc($q_bhp);

$q_low = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang_habis_pakai WHERE stok < 5");
$d_low = mysqli_fetch_assoc($q_low);

// --- 3. [BARU] QUERY NOTIFIKASI MAINTENANCE ---
// Logika: Cari barang yg perlu maintenance, dimana (Tgl Terakhir + Interval) <= Hari Ini
$sql_maint = "SELECT * FROM aset_tetap 
              WHERE perlu_maintenance = 1 
              AND (
                  CASE 
                      WHEN satuan_maintenance = 'bulan' THEN DATE_ADD(COALESCE(tgl_maintenance_terakhir, tanggal_masuk), INTERVAL interval_maintenance MONTH)
                      WHEN satuan_maintenance = 'minggu' THEN DATE_ADD(COALESCE(tgl_maintenance_terakhir, tanggal_masuk), INTERVAL interval_maintenance WEEK)
                  END <= CURDATE()
              )";
$q_maint = mysqli_query($conn, $sql_maint);
$total_maint = mysqli_num_rows($q_maint);

// --- 4. DATA UNTUK GRAFIK ---
$q_cat = mysqli_query($conn, "SELECT k.nama_kategori, COUNT(a.id_aset) as jumlah 
                              FROM aset_tetap a 
                              JOIN kategori k ON a.id_kategori = k.id_kategori 
                              GROUP BY k.nama_kategori");
$labels_cat = [];
$data_cat   = [];
while($row = mysqli_fetch_assoc($q_cat)) {
    $labels_cat[] = $row['nama_kategori'];
    $data_cat[]   = $row['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Dashboard Utama - Inventaris MTs</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>
        .card-stat { transition: transform 0.2s; cursor: default; }
        .card-stat:hover { transform: translateY(-5px); }
        .icon-box {
            width: 50px; height: 50px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
        /* Animasi Lonceng Notifikasi */
        @keyframes bell-ring {
            0% { transform: rotate(0); }
            10% { transform: rotate(30deg); }
            30% { transform: rotate(-28deg); }
            50% { transform: rotate(34deg); }
            70% { transform: rotate(-32deg); }
            90% { transform: rotate(30deg); }
            100% { transform: rotate(0); }
        }
        .bell-shake { animation: bell-ring 2s infinite; }
    </style>
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../layouts/navbar.php'; ?>

    <div class="container py-4">
        <?php if($total_maint > 0): ?>
        <div class="alert alert-warning border-warning shadow-sm mb-4 d-flex align-items-center" role="alert">
            <i class="fas fa-bell fa-2x me-3 text-warning bell-shake"></i>
            <div class="flex-grow-1">
                <h5 class="alert-heading fw-bold mb-1">Perhatian! Jadwal Maintenance Tiba</h5>
                <p class="mb-0">
                    Ada <strong><?= $total_maint ?> aset</strong> yang sudah waktunya diservis/dirawat. 
                    Cek daftarnya di bawah ini.
                </p>
            </div>
            <button class="btn btn-warning btn-sm fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#listMaint">
                Lihat Daftar <i class="fas fa-chevron-down ms-1"></i>
            </button>
        </div>

        <div class="collapse mb-4" id="listMaint">
            <div class="card border-warning">
                <div class="card-header bg-warning bg-opacity-10 text-warning-emphasis fw-bold">
                    <i class="fas fa-tools me-2"></i>Daftar Aset Perlu Servis
                </div>
                <ul class="list-group list-group-flush">
                    <?php while($m = mysqli_fetch_assoc($q_maint)): 
                        // Hitung Tanggal Jatuh Tempo
                        $last_date = $m['tgl_maintenance_terakhir'] ?: $m['tanggal_masuk'];
                        $interval  = $m['interval_maintenance'] . ' ' . ($m['satuan_maintenance'] == 'minggu' ? 'week' : 'month');
                        $next_date = date('d-m-Y', strtotime($last_date . ' + ' . $interval));
                    ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold"><?= $m['nama_barang'] ?></span> 
                            <span class="badge bg-secondary ms-2 text-code"><?= $m['kode_barang'] ?></span>
                            <div class="small text-muted">
                                Jadwal: <?= $next_date ?> (Interval: <?= $m['interval_maintenance'] ?> <?= $m['satuan_maintenance'] ?>)
                            </div>
                        </div>
                        <a href="aset-tetap/detail.php?id=<?= $m['id_aset'] ?>" class="btn btn-sm btn-outline-warning text-dark">
                            <i class="fas fa-eye me-1"></i>Cek
                        </a>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-white overflow-hidden">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">Selamat Datang, Admin!</h3>
                            <p class="text-muted mb-0">Ringkasan kondisi aset madrasah hari ini.</p>
                        </div>
                        <div class="d-none d-md-block text-end">
                            <span class="text-muted small"><?= date('l, d F Y') ?></span><br>
                            <span class="fw-bold text-dark fs-5"><?= date('H:i') ?> WIB</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card card-stat h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="text-secondary fw-bold mb-0 small ls-1">TOTAL ASET TETAP</h6>
                            <div class="icon-box bg-dark text-white rounded-circle" style="width: 40px; height: 40px;">
                                <i class="fas fa-boxes fs-6"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold text-dark mb-1"><?= number_format($d_aset['total']) ?></h2>
                        <div class="small text-secondary">
                            Nilai: Rp <?= number_format($d_aset['nilai_aset'], 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="card card-stat h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="text-secondary fw-bold mb-0 small ls-1">ASET RUSAK</h6>
                            <div class="icon-box bg-danger bg-opacity-10 text-danger rounded-circle" style="width: 40px; height: 40px;">
                                <i class="fas fa-tools fs-6"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold text-dark mb-1"><?= $d_rusak['total'] ?></h2>
                        <div class="small text-muted">Unit perlu perbaikan</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="card card-stat h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="text-secondary fw-bold mb-0 small ls-1">STOK ATK/BHP</h6>
                            <div class="icon-box bg-info bg-opacity-10 text-info rounded-circle" style="width: 40px; height: 40px;">
                                <i class="fas fa-layer-group fs-6"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold text-dark mb-1"><?= $d_bhp['total'] ?></h2>
                        <div class="small text-muted">Jenis barang terdaftar</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3">
                <div class="card card-stat h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="text-secondary fw-bold mb-0 small ls-1">STOK KRITIS</h6>
                            <div class="icon-box bg-warning bg-opacity-10 text-warning rounded-circle" style="width: 40px; height: 40px;">
                                <i class="fas fa-exclamation-triangle fs-6"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold text-dark mb-1"><?= $d_low['total'] ?></h2>
                        <div class="small text-muted">Stok sisa < 5 item</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 ps-4">
                        <h6 class="fw-bold text-dark mb-0">Distribusi Kategori Aset</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="chartKategori" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 ps-4">
                        <h6 class="fw-bold text-dark mb-0">Aksi Cepat</h6>
                    </div>
                    <div class="card-body d-grid gap-2">
                        <a href="scan-masal.php" class="btn btn-light border py-3 text-start d-flex align-items-center hover-shadow">
                            <div class="bg-dark text-white rounded p-2 me-3"><i class="fas fa-qrcode"></i></div>
                            <div>
                                <div class="fw-bold text-dark">Scan QR Code</div>
                                <div class="small text-muted">Cek info / update status</div>
                            </div>
                        </a>
                        <a href="aset-tetap/tambah.php" class="btn btn-light border py-3 text-start d-flex align-items-center hover-shadow">
                            <div class="bg-success text-white rounded p-2 me-3"><i class="fas fa-plus"></i></div>
                            <div>
                                <div class="fw-bold text-dark">Input Aset Baru</div>
                                <div class="small text-muted">Registrasi barang masuk</div>
                            </div>
                        </a>
                        <a href="habis-pakai/transaksi.php?jenis=keluar" class="btn btn-light border py-3 text-start d-flex align-items-center hover-shadow">
                            <div class="bg-danger text-white rounded p-2 me-3"><i class="fas fa-box-open"></i></div>
                            <div>
                                <div class="fw-bold text-dark">Ambil ATK</div>
                                <div class="small text-muted">Catat barang keluar</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const ctx = document.getElementById('chartKategori').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut', 
            data: {
                labels: <?= json_encode($labels_cat) ?>,
                datasets: [{
                    label: 'Jumlah Unit',
                    data: <?= json_encode($data_cat) ?>,
                    backgroundColor: '#18181b',
                    borderRadius: 4,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>