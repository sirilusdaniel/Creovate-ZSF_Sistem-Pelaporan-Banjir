<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('masyarakat');

$pageTitle = 'Beranda Masyarakat';
$user = currentUser();

$totalReports     = getTotalReportsByUser($user['id_pengguna']);
$respondedReports = getRespondedReportsByUser($user['id_pengguna']);
$pendingReports   = getPendingReportsByUser($user['id_pengguna']);

include '../../includes/header.php';
?>

<div class="row animate-on-scroll">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Halo, <?= htmlspecialchars($user['nama_lengkap']) ?></h4>
                    <p class="text-muted mb-0">Selamat datang kembali di sistem pelaporan banjir</p>
                </div>
                <div class="text-end">
                    <div class="real-time-clock h5 mb-0"></div>
                    <div class="real-time-date small text-muted"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row animate-on-scroll delay-1">
    <div class="col-md-4">
        <div class="stat-card total">
            <div class="stat-number"><?= $totalReports ?></div>
            <div class="stat-title">Total Laporan Anda</div>
            <i class="fas fa-file-alt stat-icon"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card success">
            <div class="stat-number"><?= $respondedReports ?></div>
            <div class="stat-title">Laporan Ditanggapi</div>
            <i class="fas fa-check-circle stat-icon"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card warning">
            <div class="stat-number"><?= $pendingReports ?></div>
            <div class="stat-title">Laporan Menunggu</div>
            <i class="fas fa-clock stat-icon"></i>
        </div>
    </div>
</div>

<div class="row animate-on-scroll delay-2 mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Laporan Terbaru Anda</h5>
            </div>

            <div class="card-body">
                <?php 
                $reports = getRecentReportsByUser($user['id_pengguna'], 5);

                if (!empty($reports)): ?>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Laporan</th>
                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($reports as $report): ?>

                            <?php 
                            $badgeClass = match($report['status']) {
                                'menunggu' => 'bg-warning',
                                'ditanggapi' => 'bg-info',
                                'valid' => 'bg-success',
                                'fiktif' => 'bg-danger',
                                default => ''
                            };

                            $response = getResponseForReport($report['id_laporan']);
                            ?>

                            <tr>
                                <td>#<?= str_pad($report['id_laporan'], 6, '0', STR_PAD_LEFT) ?></td>
                                <td><?= date('d M Y', strtotime($report['dibuat_pada'])) ?></td>
                                <td><?= htmlspecialchars($report['judul']) ?></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= ucfirst($report['status']) ?></span></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-outline-primary"
                                       data-bs-toggle="modal"
                                       data-bs-target="#detailLaporan<?= $report['id_laporan'] ?>">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>

                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

                <?php else: ?>

                <div class="alert alert-info">
                    Anda belum memiliki laporan.  
                    <a href="lapor.php" class="alert-link">Buat laporan sekarang</a>.
                </div>

                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<?php foreach ($reports as $report): 
$response = getResponseForReport($report['id_laporan']);
?>
<div class="modal fade" id="detailLaporan<?= $report['id_laporan'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Detail Laporan #<?= str_pad($report['id_laporan'], 6, '0', STR_PAD_LEFT) ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <?php if ($report['path_foto']): ?>
                <img src="<?= BASE_URL . '/' . UPLOAD_LAPORAN . $report['path_foto'] ?>" 
                     class="img-fluid rounded mb-3">
                <?php endif; ?>

                <h6>Deskripsi:</h6>
                <p><?= nl2br(htmlspecialchars($report['deskripsi'])) ?></p>

                <h6 class="mt-3">Lokasi:</h6>
                <p><i class="fas fa-map-marker-alt me-1"></i>
                    <?= $report['latitude'] . ', ' . $report['longitude'] ?>
                </p>

                <h6 class="mt-3">Status:</h6>
                <span class="badge <?= $badgeClass ?>"><?= ucfirst($report['status']) ?></span>

                <?php if ($response): ?>
                <div class="mt-4 p-3 bg-light rounded border">
                    <h6>Tanggapan Petugas:</h6>
                    <p><?= nl2br(htmlspecialchars($response['deskripsi'])) ?></p>

                    <?php if ($response['path_foto']): ?>
                        <img src="<?= BASE_URL . '/' . UPLOAD_TANGGAPAN . $response['path_foto'] ?>" 
                             class="img-fluid rounded mt-2">
                    <?php endif; ?>

                    <small class="text-muted d-block mt-2">
                        Ditanggapi pada: <?= date('d M Y H:i', strtotime($response['dibuat_pada'])) ?>
                    </small>
                </div>
                <?php endif; ?>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Informasi -->
<div class="row animate-on-scroll delay-3 mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Informasi Terbaru</h5></div>

            <div class="card-body">
                <?php 
                $infoList = getRecentInformations(3);

                if (!empty($infoList)): ?>
                
                <div class="row">
                    <?php foreach ($infoList as $info): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php if ($info['path_foto']): ?>
                                <img src="<?= BASE_URL . '/' . UPLOAD_INFORMASI . $info['path_foto'] ?>" 
                                     class="card-img-top">
                            <?php endif; ?>

                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($info['judul']) ?></h5>
                                <p class="small text-muted">
                                    Dipublikasikan: <?= date('d M Y', strtotime($info['dibuat_pada'])) ?>
                                </p>
                                <p><?= substr(strip_tags($info['konten']), 0, 100) ?>...</p>
                            </div>

                            <div class="card-footer bg-transparent">
                                <a href="informasi.php#info-<?= $info['id_informasi'] ?>" 
                                   class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php else: ?>
                    <div class="alert alert-info">Belum ada informasi terbaru.</div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>