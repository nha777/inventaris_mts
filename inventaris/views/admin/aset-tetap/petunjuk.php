<?php
require_once '../../../config/database.php';

$id = (int)$_GET['id'];
// Ambil nama barang dan panduannya
$query = mysqli_query($conn, "SELECT nama_barang, kode_barang, panduan_penggunaan FROM aset_tetap WHERE id_aset = $id");
$data  = mysqli_fetch_assoc($query);

// Jika tombol simpan ditekan (Admin mengedit panduan)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $panduan_baru = mysqli_real_escape_string($conn, $_POST['panduan']);
    mysqli_query($conn, "UPDATE aset_tetap SET panduan_penggunaan = '$panduan_baru' WHERE id_aset = $id");
    
    echo "<script>alert('Panduan berhasil disimpan!'); window.location.href='petunjuk.php?id=$id';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan - <?= $data['nama_barang'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/style.css">
</head>
<body class="bg-white">

    <?php include __DIR__ . '/../../layouts/navbar.php'; ?>

    <div class="container py-4">
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="display-1 text-info me-3"><i class="fas fa-book-reader"></i></div>
                    <div>
                        <h4 class="fw-bold mb-0">Cara Penggunaan</h4>
                        <p class="text-muted mb-0">Ikuti langkah di bawah untuk penggunaan yang benar & awet.</p>
                    </div>
                </div>
                
                <hr>

                <div class="content-panduan lh-lg">
                    <?php if(!empty($data['panduan_penggunaan'])): ?>
                        <?= nl2br(htmlspecialchars($data['panduan_penggunaan'])) ?>
                    <?php else: ?>
                        <div class="alert alert-secondary text-center">
                            <i class="fas fa-pencil-alt mb-2"></i><br>
                            Belum ada panduan tertulis untuk barang ini.<br>
                            Silakan isi panduan di bawah.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card bg-light border-warning">
            <div class="card-header bg-warning text-dark fw-bold">
                <i class="fas fa-edit me-2"></i>Edit Panduan (Admin)
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <textarea name="panduan" class="form-control" rows="6" placeholder="Tulis langkah-langkah pemakaian di sini..."><?= $data['panduan_penggunaan'] ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold">SIMPAN PANDUAN</button>
                </form>
            </div>
        </div>

    </div>

</body>
</html>
