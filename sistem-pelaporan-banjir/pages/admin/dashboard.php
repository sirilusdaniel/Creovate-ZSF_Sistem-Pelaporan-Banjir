<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('admin');

$pageTitle = 'Admin Dashboard';

if (!function_exists('getTotalReports')) {
    function getTotalReports() {
        global $pdo;
        return (int) $pdo->query("SELECT COUNT(*) FROM laporan")->fetchColumn();
    }
}

if (!function_exists('getPendingReports')) {
    function getPendingReports() {
        global $pdo;
        return (int) $pdo->query("SELECT COUNT(*) FROM laporan WHERE status = 'menunggu'")->fetchColumn();
    }
}

if (!function_exists('getRecentInformations')) {
    function getRecentInformations($limit = 3) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM informasi ORDER BY dibuat_pada DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

$totalUsers        = getTotalUsers();
$totalReports      = getTotalReports();
$totalInformations = getTotalInformations();
$pendingReports    = getPendingReports();

$laporanStats = [
    'menunggu'   => 0,
    'ditanggapi' => 0,
    'valid'      => 0,
    'fiktif'     => 0
];

$stmt = $pdo->query("SELECT status, COUNT(*) AS total FROM laporan GROUP BY status");
foreach ($stmt as $row) {
    $laporanStats[$row['status']] = (int)$row['total'];
}

$roleStats = [
    'admin'      => 0,
    'pemerintah' => 0,
    'masyarakat' => 0
];

$stmt = $pdo->query("SELECT peran, COUNT(*) AS total FROM pengguna GROUP BY peran");
foreach ($stmt as $row) {
    $roleStats[$row['peran']] = (int)$row['total'];
}

include '../../includes/header.php';
?>

<div class="row animate-on-scroll">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Admin Dashboard</h4>
                    <p class="text-muted mb-0">Selamat datang di panel administrasi</p>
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
    <div class="col-md-3">
        <div class="stat-card total">
            <div class="stat-number"><?= $totalUsers ?></div>
            <div class="stat-title">Total Pengguna</div>
            <i class="fas fa-users stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="stat-number"><?= $totalReports ?></div>
            <div class="stat-title">Total Laporan</div>
            <i class="fas fa-file-alt stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="stat-number"><?= $pendingReports ?></div>
            <div class="stat-title">Laporan Menunggu</div>
            <i class="fas fa-clock stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card total">
            <div class="stat-number"><?= $totalInformations ?></div>
            <div class="stat-title">Total Informasi</div>
            <i class="fas fa-newspaper stat-icon"></i>
        </div>
    </div>
</div>

<div class="row animate-on-scroll delay-2 mt-4">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Pengguna Terbaru</h5>
            </div>
            <div class="card-body">
                <?php $recentUsers = getRecentUsers(5); ?>
                <?php if (!empty($recentUsers)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Peran</th>
                                <th>Tanggal Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentUsers as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                                <td><?= htmlspecialchars($user['nama_pengguna']) ?></td>
                                <td>
                                    <span class="badge 
                                        <?= $user['peran']=='admin'?'bg-danger':($user['peran']=='pemerintah'?'bg-primary':'bg-secondary') ?>">
                                        <?= ucfirst($user['peran']) ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($user['dibuat_pada'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-end">
                    <a href="manage-users.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <?php else: ?>
                <div class="alert alert-info">Belum ada pengguna terdaftar.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Laporan Terbaru</h5>
            </div>
            <div class="card-body">
                <?php $recentReports = getRecentReports(5); ?>
                <?php if (!empty($recentReports)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentReports as $report): ?>
                            <tr>
                                <td>#<?= str_pad($report['id_laporan'], 6, '0', STR_PAD_LEFT) ?></td>
                                <td><?= htmlspecialchars(substr($report['judul'], 0, 20)) ?>...</td>
                                <td>
                                    <span class="badge 
                                        <?php
                                            echo $report['status']=='menunggu'?'bg-warning':
                                                ($report['status']=='ditanggapi'?'bg-info':
                                                ($report['status']=='valid'?'bg-success':'bg-danger'));
                                        ?>
                                    ">
                                        <?= ucfirst($report['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($report['dibuat_pada'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info">Belum ada laporan.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row animate-on-scroll delay-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi Terbaru</h5>
            </div>
            <div class="card-body">
                <?php $recentInformations = getRecentInformations(3); ?>
                <?php if (!empty($recentInformations)): ?>
                <div class="row">
                    <?php foreach ($recentInformations as $info): 
                        $author = getUserById($info['id_pengguna']);
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php if ($info['path_foto']): ?>
                            <img src="<?= BASE_URL . '/' . UPLOAD_INFORMASI . $info['path_foto'] ?>" 
                                 class="card-img-top">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($info['judul']) ?></h5>
                                <p class="text-muted small mb-1">
                                    Oleh: <?= htmlspecialchars($author['nama_lengkap']) ?>
                                </p>
                                <p class="text-muted small mb-2">
                                    <?= date('d M Y', strtotime($info['dibuat_pada'])) ?>
                                </p>
                                <p><?= substr(strip_tags($info['konten']), 0, 100) ?>...</p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-info">Belum ada informasi.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5 animate-on-scroll delay-2">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Statistik Laporan</h5></div>
            <div class="card-body">
                <canvas id="laporanChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Distribusi Pengguna</h5></div>
            <div class="card-body">
                <canvas id="penggunaChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('laporanChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: ['Menunggu', 'Ditanggapi', 'Valid', 'Fiktif'],
        datasets: [{
            data: [
                <?= (int)$laporanStats['menunggu'] ?>,
                <?= (int)$laporanStats['ditanggapi'] ?>,
                <?= (int)$laporanStats['valid'] ?>,
                <?= (int)$laporanStats['fiktif'] ?>
            ],
            backgroundColor: ['#ffc107','#17a2b8','#28a745','#dc3545']
        }]
    },
    options: { responsive: true }
});

new Chart(document.getElementById('penggunaChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Admin', 'Pemerintah', 'Masyarakat'],
        datasets: [{
            data: [
                <?= (int)$roleStats['admin'] ?>,
                <?= (int)$roleStats['pemerintah'] ?>,
                <?= (int)$roleStats['masyarakat'] ?>
            ],
            backgroundColor: ['#dc3545','#007bff','#6c757d']
        }]
    },
    options: { responsive: true }
});
</script>

<?php include '../../includes/footer.php'; ?>