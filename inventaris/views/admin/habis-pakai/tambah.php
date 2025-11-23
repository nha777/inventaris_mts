<?php
require_once '../../../config/database.php';
$kategori = mysqli_query($conn, "SELECT * FROM kategori WHERE jenis_aset = 'habis_pakai'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Tambah Item - Habis Pakai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>
    
    <div class="container py-3 pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card shadow-sm border-0">
                    <div class="card-body p-3">
                        
                        <form action="../../../action/process_bhp.php" method="POST">
                            <input type="hidden" name="aksi" value="tambah">

                            <div class="row g-3">
                                
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted">NAMA BARANG / ATK</label>
                                    <input type="text" name="nama_barang" class="form-control form-control-lg" placeholder="Contoh: Kertas A4" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold small text-muted">KATEGORI</label>
                                    <select name="id_kategori" class="form-select form-select-lg" required>
                                        <option value="">-- Pilih --</option>
                                        <?php while($k = mysqli_fetch_assoc($kategori)): ?>
                                            <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="col-6 col-md-3">
                                    <label class="form-label fw-bold small text-muted">SATUAN</label>
                                    <input type="text" name="satuan" class="form-control form-control-lg" list="list_satuan" placeholder="Pcs" required>
                                    <datalist id="list_satuan">
                                        <option value="Pcs"><option value="Box"><option value="Rim"><option value="Pack">
                                    </datalist>
                                </div>

                                <div class="col-6 col-md-3">
                                    <label class="form-label fw-bold small text-muted">HARGA</label>
                                    <input type="number" name="harga_satuan" class="form-control form-control-lg" placeholder="Rp">
                                </div>

                                <div class="col-12">
                                    <div class="bg-success-subtle p-3 rounded border border-success-subtle">
                                        <label class="form-label fw-bold text-success small">STOK AWAL SAAT INI</label>
                                        <div class="input-group input-group-lg">
                                            <input type="number" name="stok_awal" class="form-control fw-bold text-success" value="0" min="0">
                                            <span class="input-group-text bg-success text-white"><i class="fas fa-cubes"></i></span>
                                        </div>
                                        <div class="form-text small text-success-emphasis mt-1">
                                            Isi 0 jika hanya mendaftarkan nama.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">
                                        SIMPAN ITEM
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
