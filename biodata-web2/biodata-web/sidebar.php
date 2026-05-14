<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!-- SIDEBAR: 3 grid - List Group Bootstrap -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">
        <i class="bi bi-layout-sidebar me-2"></i><strong>Navigasi</strong>
    </div>
    <div class="list-group list-group-flush">
        <a href="index.php?page=home" class="list-group-item list-group-item-action <?= (!isset($_GET['page']) || $_GET['page']=='home') ? 'active' : '' ?>">
            <i class="bi bi-house-fill me-2"></i>Home
        </a>
        <a href="index.php?page=about" class="list-group-item list-group-item-action <?= (isset($_GET['page']) && $_GET['page']=='about') ? 'active' : '' ?>">
            <i class="bi bi-person-fill me-2"></i>About Me
        </a>
        <a href="index.php?page=contact" class="list-group-item list-group-item-action <?= (isset($_GET['page']) && $_GET['page']=='contact') ? 'active' : '' ?>">
            <i class="bi bi-envelope-fill me-2"></i>Contact Me
        </a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">
        <i class="bi bi-mortarboard me-2"></i><strong>My Studies</strong>
    </div>
    <div class="list-group list-group-flush">
        <a href="level/index.php" class="list-group-item list-group-item-action">
            <i class="bi bi-diagram-3-fill me-2"></i>Level Pendidikan
        </a>
        <a href="studies/index.php" class="list-group-item list-group-item-action">
            <i class="bi bi-journal-richtext me-2"></i>Riwayat Studi
        </a>
    </div>
</div>

<!-- Info User -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-secondary text-white">
        <i class="bi bi-info-circle me-2"></i><strong>Status</strong>
    </div>
    <div class="card-body p-3">
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="text-center">
                <i class="bi bi-person-check-fill text-success" style="font-size:2rem;"></i>
                <p class="mb-1 fw-bold mt-1"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></p>
                <span class="badge bg-dark"><?= htmlspecialchars($_SESSION['role']) ?></span>
                <div class="mt-2">
                    <a href="logout.php" class="btn btn-sm btn-outline-danger w-100">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center">
                <i class="bi bi-person-x text-muted" style="font-size:2rem;"></i>
                <p class="text-muted mb-2 mt-1 small">Belum login</p>
                <a href="login.php" class="btn btn-sm btn-dark w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Login
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
