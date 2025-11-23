<?php
require_once '../../../config/database.php';

// Ambil Data Lokasi
$q_lokasi = mysqli_query($conn, "SELECT * FROM lokasi ORDER BY nama_lokasi ASC");

// Ambil Data Kategori
$q_kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY jenis_aset ASC, nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Master Data</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>

    <div class="container pb-5">
        
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="fw-bold text-dark"><i class="fas fa-database me-2"></i>Master Data</h4>
                <p class="text-muted small">Kelola referensi ruangan dan kategori aset di sini.</p>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom-0 pt-3 px-4">
                <ul class="nav nav-tabs card-header-tabs" id="masterTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold text-dark" id="lokasi-tab" data-bs-toggle="tab" data-bs-target="#lokasi" type="button">
                            <i class="fas fa-map-marker-alt me-2"></i>Data Ruangan / Lokasi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold text-dark" id="kategori-tab" data-bs-toggle="tab" data-bs-target="#kategori" type="button">
                            <i class="fas fa-tags me-2"></i>Data Kategori Barang
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <div class="tab-content" id="masterTabContent">
                    
                    <div class="tab-pane fade show active" id="lokasi" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0">Daftar Ruangan</h6>
                            <button class="btn btn-dark btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalLokasi" onclick="resetFormLokasi()">
                                <i class="fas fa-plus me-1"></i>Tambah Ruangan
                            </button>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle w-100" id="tableLokasi">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Nama Ruangan</th>
                                        <th>Keterangan</th>
                                        <th width="15%" class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no=1; while($row = mysqli_fetch_assoc($q_lokasi)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-bold"><?= $row['nama_lokasi'] ?></td>
                                        <td><?= $row['keterangan'] ?: '-' ?></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-dark" onclick='editLokasi(<?= json_encode($row) ?>)'>
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="../../../action/hapus_master.php?type=lokasi&id=<?= $row['id_lokasi'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus ruangan ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="kategori" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0">Daftar Kategori</h6>
                            <button class="btn btn-dark btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalKategori" onclick="resetFormKategori()">
                                <i class="fas fa-plus me-1"></i>Tambah Kategori
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle w-100" id="tableKategori">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Nama Kategori</th>
                                        <th>Jenis Aset</th>
                                        <th width="15%" class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no=1; while($row = mysqli_fetch_assoc($q_kategori)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-bold"><?= $row['nama_kategori'] ?></td>
                                        <td>
                                            <?php if($row['jenis_aset'] == 'tetap'): ?>
                                                <span class="badge bg-dark">Aset Tetap</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Habis Pakai (ATK)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-dark" onclick='editKategori(<?= json_encode($row) ?>)'>
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="../../../action/hapus_master.php?type=kategori&id=<?= $row['id_kategori'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kategori ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalLokasi" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="titleLokasi">Tambah Ruangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../../action/process_master.php" method="POST">
                    <input type="hidden" name="aksi" id="aksiLokasi" value="tambah_lokasi">
                    <input type="hidden" name="id_lokasi" id="idLokasi">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NAMA RUANGAN</label>
                            <input type="text" name="nama_lokasi" id="namaLokasi" class="form-control" required placeholder="Contoh: Lab Komputer 1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">KETERANGAN (OPSIONAL)</label>
                            <textarea name="keterangan" id="ketLokasi" class="form-control" rows="2" placeholder="Contoh: Gedung A Lantai 2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark fw-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalKategori" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="titleKategori">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../../action/process_master.php" method="POST">
                    <input type="hidden" name="aksi" id="aksiKategori" value="tambah_kategori">
                    <input type="hidden" name="id_kategori" id="idKategori">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NAMA KATEGORI</label>
                            <input type="text" name="nama_kategori" id="namaKategori" class="form-control" required placeholder="Contoh: Elektronik / ATK">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">JENIS ASET</label>
                            <select name="jenis_aset" id="jenisKategori" class="form-select" required>
                                <option value="tetap">Aset Tetap (Meja, Komputer, dll)</option>
                                <option value="habis_pakai">Habis Pakai (Kertas, Spidol, dll)</option>
                            </select>
                            <div class="form-text small">Pilih jenis pengelolaannya.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark fw-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tableLokasi').DataTable();
            $('#tableKategori').DataTable();
        });

        // --- Logic Edit Modal Lokasi ---
        function editLokasi(data) {
            $('#titleLokasi').text('Edit Ruangan');
            $('#aksiLokasi').val('update_lokasi');
            $('#idLokasi').val(data.id_lokasi);
            $('#namaLokasi').val(data.nama_lokasi);
            $('#ketLokasi').val(data.keterangan);
            new bootstrap.Modal(document.getElementById('modalLokasi')).show();
        }
        function resetFormLokasi() {
            $('#titleLokasi').text('Tambah Ruangan');
            $('#aksiLokasi').val('tambah_lokasi');
            $('#idLokasi').val('');
            $('#namaLokasi').val('');
            $('#ketLokasi').val('');
        }

        // --- Logic Edit Modal Kategori ---
        function editKategori(data) {
            $('#titleKategori').text('Edit Kategori');
            $('#aksiKategori').val('update_kategori');
            $('#idKategori').val(data.id_kategori);
            $('#namaKategori').val(data.nama_kategori);
            $('#jenisKategori').val(data.jenis_aset);
            new bootstrap.Modal(document.getElementById('modalKategori')).show();
        }
        function resetFormKategori() {
            $('#titleKategori').text('Tambah Kategori');
            $('#aksiKategori').val('tambah_kategori');
            $('#idKategori').val('');
            $('#namaKategori').val('');
            $('#jenisKategori').val('tetap'); // Default
        }
    </script>
</body>
</html>
