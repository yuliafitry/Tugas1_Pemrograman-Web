<?php
require_once '../auth_check.php';
require_once '../koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit; }

$result = $conn->query("SELECT * FROM level WHERE id = $id");
$data = $result->fetch_assoc();
if (!$data) { header("Location: index.php"); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    if ($nama) {
        $stmt = $conn->prepare("UPDATE level SET nama = ? WHERE id = ?");
        $stmt->bind_param("si", $nama, $id);
        if ($stmt->execute()) {
            header("Location: index.php?success=edit");
            exit;
        } else {
            $error = "Gagal mengupdate data!";
        }
    } else {
        $error = "Nama level tidak boleh kosong!";
    }
}
?>
<?php include '../header.php'; ?>
<?php include '../menu.php'; ?>

<div class="container mt-4 mb-5">
    <div class="row">
        <div class="col-md-3"><?php include '../sidebar.php'; ?></div>
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2><i class="bi bi-pencil-square me-2"></i>Edit Level</h2>
                <a href="index.php" class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <hr>
            <?php if ($error): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= $error ?></div>
            <?php endif; ?>

            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white"><i class="bi bi-diagram-3 me-2"></i>Form Edit Level</div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Level</label>
                            <input type="text" class="form-control" value="<?= $data['id'] ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Level <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($_POST['nama'] ?? $data['nama']) ?>" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save me-1"></i>Update
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-x me-1"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../footer.php'; ?>
