<?php
require_once '../../../config/database.php';

// 1. Query Data Aset
$query = "SELECT a.*, k.nama_kategori, l.nama_lokasi 
          FROM aset_tetap a
          LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
          LEFT JOIN lokasi l ON a.id_lokasi = l.id_lokasi
          ORDER BY a.created_at DESC";
$result = mysqli_query($conn, $query);

// 2. Query Lokasi (Untuk Dropdown Filter)
$q_lokasi = mysqli_query($conn, "SELECT * FROM lokasi ORDER BY nama_lokasi ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Aset Tetap</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css">
    
    <link rel="stylesheet" href="../../../assets/css/style.css">

    <style>
        .btn-xs {
            padding: 0.2rem 0.4rem;
            font-size: 0.7rem;
            border-radius: 4px;
            line-height: 1;
        }
        table.dataTable tbody td.wrap-text {
            white-space: normal !important;
            word-wrap: break-word;
            min-width: 100px;
            max-width: 250px;
        }
        table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control:before {
            top: 50%;
            transform: translateY(-50%);
            background-color: var(--bs-primary);
        }
        .check-center {
            text-align: center;
            vertical-align: middle;
        }
        /* Style khusus Filter Box */
        .filter-box {
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            padding: 10px 15px;
        }
    </style>
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>

    <div class="container pb-5">
        <div class="card shadow-sm border-0 rounded-3">
            <form action="cetak_masal.php" method="POST" target="_blank">

                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <button type="submit" class="btn btn-dark btn-sm fw-bold me-1">
                            <i class="fas fa-print"></i> <span class="d-none d-sm-inline">Cetak</span>
                        </button>
                        <a href="tambah.php" class="btn btn-success btn-sm fw-bold">
                            <i class="fas fa-plus"></i> <span class="d-none d-sm-inline">Baru</span>
                        </a>
                    </div>
                </div>

                <div class="filter-box d-flex align-items-center">
                    <i class="fas fa-filter text-secondary me-2"></i>
                    <select id="filterLokasi" class="form-select form-select-sm w-auto" style="min-width: 200px;">
                        <option value="">-- Tampilkan Semua Tempat --</option>
                        <?php while($lok = mysqli_fetch_assoc($q_lokasi)): ?>
                            <option value="<?= $lok['nama_lokasi'] ?>"><?= $lok['nama_lokasi'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="card-body p-0">
                    <table id="tabelAset" class="table table-striped table-hover dt-responsive w-100">
                        <thead class="table-success">
                            <tr>
                                <th width="5%" class="text-center align-middle">No</th>
                                <th width="5%" class="text-center align-middle">
                                    <input type="checkbox" id="checkAll" class="form-check-input">
                                </th>
                                <th data-priority="1" class="align-middle">Nama Barang</th>
                                <th class="align-middle">Lokasi</th> <th class="align-middle">Kondisi</th>
                                <th data-priority="2" class="align-middle">Kode</th>
                                <th class="text-end align-middle">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="text-center align-middle fw-bold"><?= $no++ ?></td>
                                <td class="check-center">
                                    <input type="checkbox" name="ids[]" value="<?= $row['id_aset'] ?>" class="form-check-input checkItem">
                                </td>
                                <td class="wrap-text align-middle">
                                    <div class="fw-bold text-dark lh-sm"><?= $row['nama_barang'] ?></div>
                                </td>
                                <td class="align-middle"><?= $row['nama_lokasi'] ?></td>
                                <td class="align-middle">
                                    <span class="badge bg-secondary" style="font-size:0.7rem"><?= $row['kondisi'] ?></span>
                                </td>
                                <td class="align-middle">
                                    <div class="text-code text-muted small"><?= $row['kode_barang'] ?></div>
                                </td>
                                <td class="text-end align-middle">
                                   <div class="btn-group" role="group">
                                        <a href="detail.php?id=<?= $row['id_aset'] ?>" class="btn btn-xs btn-outline-info"><i class="fas fa-eye"></i></a>
                                        <a href="edit.php?id=<?= $row['id_aset'] ?>" class="btn btn-xs btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <a href="../../../action/hapus_aset.php?id=<?= $row['id_aset'] ?>" class="btn btn-xs btn-outline-danger" onclick="return confirm('Hapus?');"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('checkAll').addEventListener('change', function() {
            var checkboxes = document.querySelectorAll('.checkItem');
            for (var checkbox of checkboxes) {
                checkbox.checked = this.checked;
            }
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

    <script>
        $(document).ready(function() {
            // Simpan DataTable dalam variabel agar bisa diakses event lain
            var table = $('#tabelAset').DataTable({
                responsive: {
                    details: { type: 'column', target: 0 }
                },
                columnDefs: [
                    { className: 'dtr-control', orderable: false, targets: 0 },
                    { orderable: false, targets: [1, 6] }
                ],
                order: [[0, 'asc']],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json',
                    search: "",
                    searchPlaceholder: "Cari..."
                }
            });

            // --- LOGIKA FILTER LOKASI ---
            $('#filterLokasi').on('change', function() {
                var lokasi = $(this).val();
                // Kolom Lokasi ada di index ke-3 (0=No, 1=Check, 2=Nama, 3=Lokasi)
                // Gunakan regex untuk pencarian akurat (exact match) agar "Lab 1" tidak muncul saat cari "Lab 10"
                if(lokasi !== "") {
                    // Escape karakter regex jika ada tanda kurung dll
                    var term = '^' + lokasi.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '$';
                    table.column(3).search(term, true, false).draw();
                } else {
                    // Jika pilih "Semua", reset search
                    table.column(3).search('').draw();
                }
            });
        });
    </script>
</body>
</html>
