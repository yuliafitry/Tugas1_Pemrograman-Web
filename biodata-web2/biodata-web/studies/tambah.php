<?php
require_once '../auth_check.php';
require_once '../koneksi.php';

$error = '';
$levels = $conn->query("SELECT * FROM level ORDER BY id ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama'] ?? '');
    $idlevel     = (int)($_POST['idlevel'] ?? 0);
    $tahun_lulus = trim($_POST['tahun_lulus'] ?? '');
    $foto_path   = '';

    if (!$nama || !$idlevel) {
        $error = "Nama sekolah dan level wajib diisi!";
    } else {
        // Upload foto
        if (!empty($_FILES['foto_sekolah']['name'])) {
            $ext     = pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array(strtolower($ext), $allowed)) {
                $error = "Format foto tidak didukung! Gunakan JPG, PNG, GIF, atau WEBP.";
            } elseif ($_FILES['foto_sekolah']['size'] > 2 * 1024 * 1024) {
                $error = "Ukuran foto maksimal 2MB!";
            } else {
                $upload_dir = '../assets/uploads/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                $filename  = 'school_' . time() . '_' . rand(100,999) . '.' . $ext;
                $foto_path = 'assets/uploads/' . $filename;
                if (!move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], $upload_dir . $filename)) {
                    $error = "Gagal mengupload foto!";
                    $foto_path = '';
                }
            }
        }

        if (!$error) {
            $keterangan = ''; // kosong karena tidak dipakai di form
            $stmt = $conn->prepare("INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sisss", $nama, $idlevel, $keterangan, $tahun_lulus, $foto_path);
            if ($stmt->execute()) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal menyimpan data!";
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
                <h2><i class="bi bi-plus-circle me-2"></i>Tambah Studies</h2>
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
                    <i class="bi bi-journal-plus me-2"></i>Form Tambah Riwayat Studi
                </div>
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">

                        <!-- Nama Sekolah -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Sekolah/Instansi <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   placeholder="Contoh: SDN 01 Harapan, SMAN 1 Bersatu, Universitas Indonesia"
                                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                        </div>

                        <!-- Level -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Level <span class="text-danger">*</span></label>
                            <select name="idlevel" class="form-select" required>
                                <option value="">-- Pilih Level Pendidikan --</option>
                                <?php
                                $levels->data_seek(0);
                                while ($lv = $levels->fetch_assoc()):
                                ?>
                                <option value="<?= $lv['id'] ?>"
                                    <?= (isset($_POST['idlevel']) && $_POST['idlevel'] == $lv['id']) ? 'selected' : '' ?>>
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
                                   placeholder="Contoh: 2021"
                                   value="<?= htmlspecialchars($_POST['tahun_lulus'] ?? '') ?>">
                        </div>

                        <!-- Foto Sekolah -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Sekolah</label>
                            <input type="file" name="foto_sekolah" class="form-control" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF, WEBP. Maksimal 2MB.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-dark">
                                <i class="bi bi-save me-1"></i>Simpan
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
