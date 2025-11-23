<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('pemerintah');

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: home.php');
    exit();
}

$reportId = $_GET['id'];
$report   = getReportById($reportId);

if (!$report || $report['status'] !== 'menunggu') {
    header('Location: home.php');
    exit();
}

$reporter = getUserById($report['id_pengguna']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status    = $_POST['status'];
    $deskripsi = trim($_POST['deskripsi']);
    $foto      = $_FILES['foto'] ?? null;

    if ($deskripsi === '') {
        $_SESSION['error_message'] = "Deskripsi tanggapan harus diisi.";
    } else {
        $send = respondToReport($_SESSION['user_id'], $reportId, $status, $deskripsi, $foto);

        if ($send) {
            $_SESSION['success_message'] = "Tanggapan berhasil dikirim.";
            header('Location: home.php');
            exit();
        } else {
            $_SESSION['error_message'] = "Gagal mengirim tanggapan. Silakan coba lagi.";
        }
    }
}

$pageTitle = 'Tanggapi Laporan';
include '../../includes/header.php';
?>

<div class="row animate-on-scroll">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0">
                    <i class="fas fa-comment-dots me-2"></i>
                    Tanggapi Laporan #<?= str_pad($report['id_laporan'], 6, '0', STR_PAD_LEFT); ?>
                </h4>
            </div>

            <div class="card-body">

                <?php if (!empty($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger">
                        <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                    </div>
                <?php endif; ?>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Detail Laporan</h5>
                        <p><strong>Pelapor:</strong> <?= htmlspecialchars($reporter['nama_lengkap']); ?></p>
                        <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($report['dibuat_pada'])); ?></p>
                        <p><strong>Lokasi:</strong> <?= $report['latitude'] . ', ' . $report['longitude']; ?></p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Judul:</strong> <?= htmlspecialchars($report['judul']); ?></p>
                        <p><strong>Deskripsi:</strong></p>
                        <p><?= nl2br(htmlspecialchars($report['deskripsi'])); ?></p>
                    </div>
                </div>

                <?php if (!empty($report['path_foto'])): ?>
                <div class="mb-4">
                    <h5>Foto Laporan</h5>
                    <img src="<?= BASE_URL . '/' . UPLOAD_LAPORAN . $report['path_foto']; ?>"
                         class="img-fluid rounded shadow-sm"
                         style="max-height: 320px; object-fit: cover;">
                </div>
                <?php endif; ?>

                <hr>

                <h5 class="mb-3">Formulir Tanggapan</h5>

                <form action="tanggapi.php?id=<?= $reportId; ?>" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">Status Tanggapan</label>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status1"
                                   value="ditanggapi" checked>
                            <label class="form-check-label" for="status1">Ditanggapi (default)</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status2"
                                   value="valid">
                            <label class="form-check-label" for="status2">Valid (benar terjadi)</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status3"
                                   value="fiktif">
                            <label class="form-check-label" for="status3">Fiktif (tidak benar terjadi)</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Tanggapan</label>
                        <textarea class="form-control" name="deskripsi" rows="4" required
                                  placeholder="Tuliskan tindakan yang dilakukan atau alasan status ditetapkan"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Bukti (Opsional)</label>
                        <input type="file" class="form-control" name="foto" accept="image/*">
                        <small class="text-muted">Format JPG/PNG, maksimal 2MB.</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="home.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Tanggapan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>