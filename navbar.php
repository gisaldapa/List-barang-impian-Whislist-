<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4" style="background: linear-gradient(135deg, #2980b9, #2c3e50); border-radius: 0 0 15px 15px;">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold text-white fs-4" href="index.php">
            <i class="fa-solid fa-gift me-2 text-warning floating-element"></i> Fancy Wishlist
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-2">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 text-white <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active bg-primary fw-bold' : ''; ?>" href="index.php">
                        <i class="fa-solid fa-list-check me-1"></i> Kelola Wishlist
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 text-white <?= (basename($_SERVER['PHP_SELF']) == 'media.php') ? 'active bg-primary fw-bold' : ''; ?>" href="media.php">
                        <i class="fa-solid fa-clapperboard me-1"></i> Media & Hiburan
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <a href="logout.php" class="btn btn-danger btn-sm rounded-pill px-4 shadow" onclick="return confirm('Yakin ingin keluar?');">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</nav>