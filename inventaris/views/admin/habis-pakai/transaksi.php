<?php
require_once '../../../config/database.php';

// 1. Tangkap Jenis Transaksi (masuk / keluar)
$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : 'keluar';
$is_masuk = ($jenis == 'masuk');

// Judul & Warna Dinamis
$page_title = $is_masuk ? "Barang Masuk (Restock)" : "Barang Keluar (Ambil)";
$bg_color   = $is_masuk ? "bg-primary" : "bg-danger";
$btn_color  = $is_masuk ? "btn-primary" : "btn-danger";
$icon       = $is_masuk ? "fa-arrow-down" : "fa-arrow-up"; // Panah masuk/keluar

// Ambil Daftar Barang untuk Dropdown
$query_barang = mysqli_query($conn, "SELECT * FROM barang_habis_pakai ORDER BY nama_barang ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Transaksi <?= $page_title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>
    
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6"> <div class="card">
            <div class="card-body p-4">
                
                <div class="text-center mb-4">
                    <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-exchange-alt fs-3"></i>
                    </div>
                    <h4 class="fw-bold">Transaksi Baru</h4>
                    <p class="text-muted">Catat barang masuk atau keluar</p>
                </div>
                        
                        <form action="../../../action/process_transaksi_bhp.php" method="POST">
                            <input type="hidden" name="jenis_transaksi" value="<?= $jenis ?>">

                            <div class="row g-3">
                                
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted">TANGGAL TRANSAKSI</label>
                                    <input type="date" name="tanggal" class="form-control form-control-lg" value="<?= date('Y-m-d') ?>" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted">PILIH BARANG</label>
                                    <select name="id_barang" class="form-select form-select-lg" id="selectBarang" required>
                                        <option value="">-- Cari Nama Barang --</option>
                                        <?php while($b = mysqli_fetch_assoc($query_barang)): ?>
                                            <option value="<?= $b['id_barang'] ?>" data-stok="<?= $b['stok'] ?>" data-satuan="<?= $b['satuan'] ?>">
                                                <?= $b['nama_barang'] ?> (Stok: <?= $b['stok'] ?> <?= $b['satuan'] ?>)
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                    <div id="infoStok" class="form-text text-danger fw-bold mt-1" style="display:none;">
                                        Sisa Stok saat ini: <span id="valStok">0</span>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted">JUMLAH (QTY)</label>
                                    <input type="number" name="jumlah" id="inputJumlah" class="form-control form-control-lg fw-bold text-center" placeholder="0" required min="1">
                                </div>

                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted">SATUAN</label>
                                    <input type="text" id="viewSatuan" class="form-control form-control-lg bg-light" readonly>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted">
                                        <?= $is_masuk ? "DARI SUPLIER / TOKO" : "DIAMBIL OLEH / DIVISI" ?>
                                    </label>
                                    <input type="text" name="keterangan" class="form-control form-control-lg" 
                                           placeholder="<?= $is_masuk ? 'Contoh: Sinar Barokah' : 'Contoh: Guru/TU' ?>" required>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn <?= $btn_color ?> btn-lg w-100 fw-bold shadow-sm py-3">
                                        <i class="fas fa-save me-2"></i>SIMPAN TRANSAKSI
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // 1. Aktifkan Select2 (Searchable Dropdown)
            $('#selectBarang').select2({
                theme: 'bootstrap-5',
                placeholder: 'Ketik nama barang...',
                width: '100%'
            });

            // 2. Logika Deteksi Stok saat memilih barang
            $('#selectBarang').on('change', function() {
                // Ambil data dari atribut option yg dipilih
                var option = $(this).find(':selected');
                var stok = option.data('stok');
                var satuan = option.data('satuan');

                // Tampilkan di input
                $('#valStok').text(stok);
                $('#viewSatuan').val(satuan);
                $('#infoStok').show();

                // Validasi Barang Keluar (Gak boleh lebih dari stok)
                <?php if(!$is_masuk): ?>
                    $('#inputJumlah').attr('max', stok);
                <?php endif; ?>
            });

            // 3. Validasi Realtime Barang Keluar
            <?php if(!$is_masuk): ?>
            $('#inputJumlah').on('input', function() {
                var max = parseInt($(this).attr('max'));
                var val = parseInt($(this).val());
                if(val > max) {
                    alert('Stok tidak cukup! Sisa hanya: ' + max);
                    $(this).val(max);
                }
            });
            <?php endif; ?>
        });
    </script>
</body>
</html>
