<nav class="navbar navbar-expand-lg fixed-top bg-white border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $base_url ?>/views/admin/dashboard.php">
            <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="fas fa-box fs-6"></i>
            </div>
            <span class="fw-bold text-dark" style="letter-spacing: -0.5px;">Inventaris MTs SB</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <i class="fas fa-bars text-dark"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>/views/admin/dashboard.php">
                        <i class="fas fa-home me-1 opacity-50"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>/views/admin/aset-tetap/index.php">
                        <i class="fas fa-chair me-1 opacity-50"></i> Aset Tetap
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>/views/admin/habis-pakai/index.php">
                        <i class="fas fa-box-open me-1 opacity-50"></i> Habis Pakai
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>/views/admin/scan-masal.php">
                        <i class="fas fa-qrcode me-1 opacity-50"></i> Scan QR
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div style="height: 80px;"></div>