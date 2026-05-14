<?php
require_once '../auth_check.php';
require_once '../koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit; }

$result = $conn->query("SELECT * FROM studies WHERE id = $id");
$data = $result->fetch_assoc();
if (!$data) { header("Location: index.php"); exit; }

$levels = $conn->query("SELECT * FROM level ORDER BY id ASC");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama'] ?? '');
    $idlevel     = (int)($_POST['idlevel'] ?? 0);
    $tahun_lulus = trim($_POST['tahun_lulus'] ?? '');
    $foto_path   = $data['foto_sekolah']; // default foto lama

    if (!$nama || !$idlevel) {
        $error = "Nama sekolah dan level wajib diisi!";
    } else {
        // Upload foto baru jika ada
        if (!empty($_FILES['foto_sekolah']['name'])) {
            $ext     = pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array(strtolower($ext), $allowed)) {
                $error = "Format foto tidak didukung!";
            } elseif ($_FILES['foto_sekolah']['size'] > 2 * 1024 * 1024) {
                $error = "Ukuran foto maksimal 2MB!";
            } else {
                $upload_dir = '../assets/uploads/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                $filename = 'school_' . time() . '_' . rand(100,999) . '.' . $ext;
                $new_path = 'assets/uploads/' . $filename;
                if (move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], $upload_dir . $filename)) {
                    // Hapus foto lama jika ada
                    if ($data['foto_sekolah'] && file_exists('../' . $data['foto_sekolah'])) {
                        unlink('../' . $data['foto_sekolah']);
                    }
                    $foto_path = $new_path;
                } else {
                    $error = "Gagal mengupload foto baru!";
                }
            }
        }

        if (!$error) {
            $keterangan = $data['keterangan']; // simpan keterangan lama
            $stmt = $conn->prepare("UPDATE studies SET nama=?, idlevel=?, keterangan=?, tahun_lulus=?, foto_sekolah=? WHERE id=?");
            $stmt->bind_param("sisssi", $nama, $idlevel, $keterangan, $tahun_lulus, $foto_path, $id);
            if ($stmt->execute()) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal mengupdate data!";
            }
        }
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
                <h2><i class="bi bi-pencil-square me-2"></i>Edit Studies</h2>
                <a href="index.php" class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <hr>

            <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
            </div>
            <?php endif; ?>

            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white">
                    <i class="bi bi-journal-pen me-2"></i>Form Edit Riwayat Studi
                </div>
                <div class="card-body p-4">

                    <!-- Preview foto lama -->
                    <?php if ($data['foto_sekolah'] && file_exists('../' . $data['foto_sekolah'])): ?>
                    <div class="mb-3 text-center">
                        <img src="../<?= htmlspecialchars($data['foto_sekolah']) ?>"
                             style="max-height:120px; border-radius:8px;" class="shadow-sm border">
                        <p class="small text-muted mt-1">Foto saat ini — kosongkan input di bawah jika tidak ingin mengubah</p>
                    </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">

                        <!-- Nama Sekolah -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Sekolah/Instansi <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($_POST['nama'] ?? $data['nama']) ?>" required>
                        </div>

                        <!-- Level -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Level <span class="text-danger">*</span></label>
                            <select name="idlevel" class="form-select" required>
                                <option value="">-- Pilih Level Pendidikan --</option>
                                <?php
                                $levels->data_seek(0);
                                while ($lv = $levels->fetch_assoc()):
                                    $sel_id = $_POST['idlevel'] ?? $data['idlevel'];
                                ?>
                                <option value="<?= $lv['id'] ?>" <?= ($sel_id == $lv['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lv['nama']) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Tahun Lulus -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tahun Lulus</label>
                            <input type="number" name="tahun_lulus" class="form-control"
                                   min="1990" max="<?= date('Y') + 10 ?>"
                                   value="<?= htmlspecialchars($_POST['tahun_lulus'] ?? $data['tahun_lulus']) ?>">
                        </div>

                        <!-- Foto Sekolah -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Ganti Foto Sekolah (opsional)</label>
                            <input type="file" name="foto_sekolah" class="form-control" accept="image/*">
                            <div class="form-text">Kosongkan jika tidak ingin mengganti foto. Maks 2MB.</div>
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
