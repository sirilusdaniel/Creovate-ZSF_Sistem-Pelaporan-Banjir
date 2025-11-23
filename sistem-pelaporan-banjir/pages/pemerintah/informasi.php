<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('pemerintah');

$pageTitle = 'Kelola Informasi';

// Proses tambah informasi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'create_information') {
        $judul  = trim($_POST['judul']);
        $konten = trim($_POST['konten']);
        $foto   = $_FILES['foto'] ?? null;

        if ($judul === '' || $konten === '') {
            $_SESSION['error_message'] = "Judul dan konten harus diisi.";
        } else {

            $create = createInformation($_SESSION['user_id'], $judul, $konten, $foto);

            if ($create) {
                $_SESSION['success_message'] = "Informasi berhasil dipublikasikan.";
                header('Location: informasi.php');
                exit();
            } else {
                $_SESSION['error_message'] = "Gagal mempublikasikan informasi.";
            }
        }
    }
}

// Ambil semua informasi yang dibuat oleh user pemerintah ini
$informations = getInformationsByUser($_SESSION['user_id']);

include '../../includes/header.php';
?>

<div class="position-absolute w-100" style="z-index:-1;height:200px;overflow:hidden;">
    <svg viewBox="0 0 500 200" preserveAspectRatio="none" style="height:100%;width:100%;">
        <path d="M0,0 C150,150 350,0 500,100 L500,0 L0,0 Z"
              style="stroke:none; fill:#DDEB9D;"></path>
    </svg>
</div>

<div class="container py-5">

    <!-- Alert sukses -->
    <?php if (!empty($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success_message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php unset($_SESSION['success_message']); endif; ?>

    <!-- Alert error -->
    <?php if (!empty($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $_SESSION['error_message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php unset($_SESSION['error_message']); endif; ?>

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-newspaper me-2"></i> Kelola Informasi</h4>
                <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#tambahInformasiModal">
                    <i class="fas fa-plus me-1"></i> Tambah Informasi
                </button>
            </div>
        </div>

        <div class="card-body">

            <?php if (!empty($informations)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th>Judul</th>
                                <th>Dipublikasikan Pada</th>
                                <th>Komentar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($informations as $info): ?>
                                <tr>
                                    <td><?= htmlspecialchars($info['judul']); ?></td>
                                    <td><?= date('d M Y H:i', strtotime($info['dibuat_pada'])); ?></td>
                                    <td><?= getCommentCountForInformation($info['id_informasi']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada informasi yang dipublikasikan</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<!-- Modal Tambah Informasi -->
<div class="modal fade" id="tambahInformasiModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Informasi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="informasi.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="create_information">

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konten</label>
                        <textarea class="form-control" name="konten" rows="6" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto (Opsional)</label>
                        <input type="file" class="form-control" name="foto" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB.</small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Publikasikan</button>
                </div>
            </form>

        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>