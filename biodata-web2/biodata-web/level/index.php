<?php
require_once '../auth_check.php';
require_once '../koneksi.php';

$success = $error = '';

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Cek apakah level digunakan di studies
    $check = $conn->query("SELECT COUNT(*) as total FROM studies WHERE idlevel = $id");
    $row = $check->fetch_assoc();
    if ($row['total'] > 0) {
        $error = "Level tidak bisa dihapus karena masih digunakan di data Studies!";
    } else {
        $conn->query("DELETE FROM level WHERE id = $id");
        $success = "Data level berhasil dihapus!";
    }
}

// Ambil semua level
$levels = $conn->query("SELECT * FROM level ORDER BY id ASC");
?>
<?php include '../header.php'; ?>
<?php include '../menu.php'; ?>

<div class="container mt-4 mb-5">
    <div class="row">
        <div class="col-md-3">
            <?php include '../sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0"><i class="bi bi-diagram-3-fill me-2"></i>Level Pendidikan</h2>
                <a href="tambah.php" class="btn btn-dark">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Level
                </a>
            </div>
            <hr>

            <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i><?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white">
                    <i class="bi bi-table me-2"></i>Daftar Level Pendidikan
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th width="60">No</th>
                                    <th>ID</th>
                                    <th>Nama Level</th>
                                    <th width="160" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = $levels->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><span class="badge bg-secondary"><?= $row['id'] ?></span></td>
                                    <td><i class="bi bi-mortarboard me-2 text-muted"></i><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="?delete=<?= $row['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin hapus level <?= htmlspecialchars($row['nama']) ?>?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if ($levels->num_rows === 0): ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data level.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
