<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('pemerintah');

$pageTitle = 'Beranda Pemerintah';
$user = currentUser();

// Statistik laporan
$totalReports      = getTotalReports();
$respondedReports  = getRespondedReports();
$pendingReports    = getPendingReports();

// Data laporan
$pendingList  = getRecentPendingReports(5);
$responseList = getRecentResponses(3);

include '../../includes/header.php';
?>

<div class="row animate-on-scroll">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Halo, <?= htmlspecialchars($user['nama_lengkap']); ?></h4>
                    <p class="text-muted mb-0">Selamat datang di dashboard pemerintah</p>
                </div>
                <div class="text-end">
                    <div class="real-time-clock h5 mb-0"></div>
                    <div class="real-time-date small text-muted"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik -->
<div class="row animate-on-scroll delay-1">
    <div class="col-md-4">
        <div class="stat-card total">
            <div class="stat-number"><?= $totalReports; ?></div>
            <div class="stat-title">Total Laporan</div>
            <i class="fas fa-file-alt stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card success">
            <div class="stat-number"><?= $respondedReports; ?></div>
            <div class="stat-title">Laporan Ditanggapi</div>
            <i class="fas fa-check-circle stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card warning">
            <div class="stat-number"><?= $pendingReports; ?></div>
            <div class="stat-title">Menunggu Tanggapan</div>
            <i class="fas fa-clock stat-icon"></i>
        </div>
    </div>
</div>

<!-- Pending Reports -->
<div class="row animate-on-scroll delay-2 mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Laporan Terbaru yang Perlu Ditanggapi</h5>
            </div>
            <div class="card-body">

                <?php if (!empty($pendingList)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Pelapor</th>
                                    <th>Judul</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pendingList as $p): 
                                    $reporter = getUserById($p['id_pengguna']);
                                ?>
                                <tr>
                                    <td>#<?= str_pad($p['id_laporan'], 6, '0', STR_PAD_LEFT); ?></td>
                                    <td><?= date('d M Y', strtotime($p['dibuat_pada'])); ?></td>
                                    <td><?= htmlspecialchars($reporter['nama_lengkap']); ?></td>
                                    <td><?= htmlspecialchars($p['judul']); ?></td>
                                    <td>
                                        <a href="tanggapi.php?id=<?= $p['id_laporan']; ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-comment-dots me-1"></i> Tanggapi
                                        </a>

                                        <button class="btn btn-sm btn-outline-secondary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailLaporan<?= $p['id_laporan']; ?>">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i> Tidak ada laporan yang menunggu tanggapan.
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pending -->
<?php if (!empty($pendingList)): ?>
<?php foreach ($pendingList as $p): 
    $reporter = getUserById($p['id_pengguna']);
?>
<div class="modal fade" id="detailLaporan<?= $p['id_laporan']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Detail Laporan #<?= str_pad($p['id_laporan'], 6, '0', STR_PAD_LEFT); ?></h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Pelapor:</strong> <?= htmlspecialchars($reporter['nama_lengkap']); ?></p>
                        <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($p['dibuat_pada'])); ?></p>
                        <p><strong>Lokasi:</strong> <?= $p['latitude'] . ', ' . $p['longitude']; ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-warning">Menunggu</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Judul:</strong> <?= htmlspecialchars($p['judul']); ?></p>
                        <p><strong>Deskripsi:</strong></p>
                        <p><?= nl2br(htmlspecialchars($p['deskripsi'])); ?></p>
                    </div>
                </div>

                <h6>Foto:</h6>
                <?php if ($p['path_foto']): ?>
                    <img src="<?= BASE_URL . '/' . UPLOAD_LAPORAN . $p['path_foto']; ?>" class="img-fluid rounded">
                <?php else: ?>
                    <p class="text-muted">Tidak ada foto</p>
                <?php endif; ?>
            </div>

            <div class="modal-footer">
                <a href="tanggapi.php?id=<?= $p['id_laporan']; ?>" class="btn btn-primary">
                    <i class="fas fa-comment-dots me-1"></i> Tanggapi
                </a>
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<!-- Riwayat Tanggapan -->
<div class="row animate-on-scroll delay-3 mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Laporan Terakhir yang Ditanggapi</h5></div>

            <div class="card-body">

                <?php if (!empty($responseList)): ?>
                <div class="row">
                    <?php foreach ($responseList as $r): 
                        $report = getReportById($r['id_laporan']);
                        $reporter = getUserById($report['id_pengguna']);
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">

                            <div class="card-header">
                                <h6 class="mb-0">Laporan #<?= str_pad($report['id_laporan'], 6, '0', STR_PAD_LEFT); ?></h6>
                            </div>

                            <div class="card-body">
                                <p><strong>Pelapor:</strong> <?= htmlspecialchars($reporter['nama_lengkap']); ?></p>
                                <p><strong>Judul:</strong> <?= htmlspecialchars($report['judul']); ?></p>

                                <p><strong>Status:</strong>
                                    <span class="badge 
                                        <?= $r['status']=='valid' ? 'bg-success' : ($r['status']=='fiktif' ? 'bg-danger' : 'bg-info'); ?>">
                                        <?= ucfirst($r['status']); ?>
                                    </span>
                                </p>

                                <p><strong>Tanggapan:</strong></p>
                                <p><?= substr(strip_tags($r['deskripsi']), 0, 100); ?>...</p>
                            </div>

                            <div class="card-footer bg-transparent">
                                <button class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailTanggapan<?= $r['id_tanggapan']; ?>">
                                    <i class="fas fa-eye me-1"></i> Detail
                                </button>
                            </div>

                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <div class="alert alert-info">Belum ada laporan yang ditanggapi.</div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<!-- Modal Tanggapan -->
<?php if (!empty($responseList)): ?>
<?php foreach ($responseList as $r): 
    $rep = getReportById($r['id_laporan']);
    $repUser = getUserById($rep['id_pengguna']);
?>
<div class="modal fade" id="detailTanggapan<?= $r['id_tanggapan']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Tanggapan</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <h6>Detail Laporan</h6>
                <p><strong>No:</strong> #<?= str_pad($rep['id_laporan'], 6, '0', STR_PAD_LEFT); ?></p>
                <p><strong>Pelapor:</strong> <?= htmlspecialchars($repUser['nama_lengkap']); ?></p>
                <p><strong>Lokasi:</strong> <?= $rep['latitude'] . ', ' . $rep['longitude']; ?></p>

                <hr>

                <h6>Tanggapan</h6>
                <p><strong>Status:</strong>
                    <span class="badge 
                        <?= $r['status']=='valid' ? 'bg-success' : ($r['status']=='fiktif' ? 'bg-danger' : 'bg-info'); ?>">
                        <?= ucfirst($r['status']); ?>
                    </span>
                </p>

                <p><?= nl2br(htmlspecialchars($r['deskripsi'])); ?></p>

                <?php if ($r['path_foto']): ?>
                    <img src="<?= BASE_URL . '/' . UPLOAD_TANGGAPAN . $r['path_foto']; ?>" class="img-fluid rounded mt-2">
                <?php endif; ?>

                <p class="text-muted mt-2"><small>Ditanggapi pada: <?= date('d M Y H:i', strtotime($r['dibuat_pada'])); ?></small></p>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<?php include '../../includes/footer.php'; ?>