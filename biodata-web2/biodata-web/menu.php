<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!-- MENU: 12 grid - Navbar Bootstrap -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-person-badge me-2"></i>MyBiodata
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=home">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=about">
                        <i class="bi bi-person me-1"></i>About Me
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=contact">
                        <i class="bi bi-envelope me-1"></i>Contact Me
                    </a>
                </li>
                <!-- My Studies Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-book me-1"></i>My Studies
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li>
                            <a class="dropdown-item" href="/biodata-web2/biodata-web/level/index.php">
                        Level
                    </a>
                    <a class="dropdown-item" href="/biodata-web2/biodata-web/studies/index.php">
                         Studies
                    </a>
                        </li>
                    </ul>
                </li>

                <?php if (!isset($_SESSION['user_id'])): ?>
                <!-- Tampil Login jika belum login -->
                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Jika sudah login: tampil nama + role + logout -->
            <?php if (isset($_SESSION['user_id'])): ?>
            <div class="d-flex align-items-center">
                <div class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-check-fill me-1"></i>
                            <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>
                            <span class="badge bg-secondary ms-1"><?= htmlspecialchars($_SESSION['role']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                            <li><span class="dropdown-item-text text-muted small">Login sebagai <?= htmlspecialchars($_SESSION['role']) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</nav>
