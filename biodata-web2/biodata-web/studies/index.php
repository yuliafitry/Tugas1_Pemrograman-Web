<?php
require_once '../auth_check.php';
require_once '../koneksi.php';

$success = $error = '';

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $row = $conn->query("SELECT foto_sekolah FROM studies WHERE id = $id")->fetch_assoc();
    if ($row && $row['foto_sekolah'] && file_exists('../' . $row['foto_sekolah'])) {
        unlink('../' . $row['foto_sekolah']);
    }
    $conn->query("DELETE FROM studies WHERE id = $id");
    $success = "Data studies berhasil dihapus!";
}

// Query studies
$studies = $conn->query("
    SELECT s.*, l.nama AS nama_level
    FROM studies s
    LEFT JOIN level l ON s.idlevel = l.id
    ORDER BY s.tahun_lulus ASC, s.id ASC
");
?>
<?php include '../header.php'; ?>
<?php include '../menu.php'; ?>

<div class="container mt-4 mb-5">
    <div class="row">
        <div class="col-md-3"><?php include '../sidebar.php'; ?></div>
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0"><i class="bi bi-journal-richtext me-2"></i>Riwayat Studi</h2>
                <a href="tambah.php" class="btn btn-dark">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Studies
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
                    <i class="bi bi-table me-2"></i>Daftar Riwayat Pendidikan
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th width="50">No</th>
                                    <th width="80">Foto</th>
                                    <th>Nama Sekolah</th>
                                    <th width="120">Tahun Lulus</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($row = $studies->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?php if ($row['foto_sekolah'] && file_exists('../' . $row['foto_sekolah'])): ?>
                                            <img src="../<?= htmlspecialchars($row['foto_sekolah']) ?>"
                                                 style="width:55px;height:45px;object-fit:cover;"
                                                 class="rounded shadow-sm">
                                        <?php else: ?>
                                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                                 style="width:55px;height:45px;font-size:1.3rem;">
                                                <i class="bi bi-building"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                                    <td>
                                        <?php if ($row['tahun_lulus']): ?>
                                            <span class="badge bg-dark"><?= $row['tahun_lulus'] ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="?delete=<?= $row['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin hapus data <?= htmlspecialchars($row['nama']) ?>?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if ($studies->num_rows === 0): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox me-2"></i>Belum ada data studies.
                                    </td>
                                </tr>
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
