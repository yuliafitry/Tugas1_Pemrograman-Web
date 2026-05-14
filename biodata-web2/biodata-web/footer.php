<!-- FOOTER: 12 grid - Alerts Bootstrap -->
<footer class="mt-5">
    <div class="container-fluid px-0">
        <!-- Alert info -->
        <div class="alert alert-dark rounded-0 mb-0 py-4" role="alert">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                        <h5 class="mb-1"><i class="bi bi-person-badge me-2"></i>MyBiodata</h5>
                        <small class="text-muted">Personal Home Page &copy; <?= date('Y') ?></small>
                    </div>
                    <div class="col-md-4 text-center mb-3 mb-md-0">
                        <div class="alert alert-info py-2 mb-0" role="alert">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Dibuat dengan <strong>Bootstrap 5</strong> by Yulia Fitri
                        </div>
                    </div>
                    <div class="col-md-4 text-center text-md-end">
                        <a href="index.php?page=home" class="btn btn-sm btn-outline-light me-1">Home</a>
                        <a href="index.php?page=about" class="btn btn-sm btn-outline-light me-1">About</a>
                        <a href="index.php?page=contact" class="btn btn-sm btn-outline-light">Contact</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="alert alert-warning rounded-0 mb-0 py-2 text-center" role="alert">
            <small><i class="bi bi-code-slash me-1"></i>Tugas Pemrograman Web — <?= date('Y') ?> | Framework: <strong>Bootstrap 5 + Bootswatch Lux</strong></small>
        </div>
    </div>
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
