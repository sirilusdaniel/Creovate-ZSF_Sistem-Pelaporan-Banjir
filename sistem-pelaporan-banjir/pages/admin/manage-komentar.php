<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('admin');

$pageTitle = 'Kelola Komentar';

$stmt = $pdo->query("
    SELECT k.*, u.nama_lengkap, i.judul
    FROM komentar k
    JOIN pengguna u ON k.id_pengguna = u.id_pengguna
    JOIN informasi i ON k.id_informasi = i.id_informasi
    ORDER BY k.dibuat_pada DESC
");
$komentar = $stmt->fetchAll();

if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete') {
    $komentarId = $_GET['id'];

    if (ctype_digit($komentarId)) {
        $stmtDel = $pdo->prepare("DELETE FROM komentar WHERE id_komentar = ?");
        $stmtDel->execute([$komentarId]);

        $_SESSION['success_message'] = "Komentar berhasil dihapus.";
    }

    header("Location: manage-komentar.php");
    exit;
}

include '../../includes/header.php';
?>

<div class="container py-4">
    <h4 class="mb-4"><i class="fas fa-comments me-2"></i> Kelola Komentar</h4>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success_message']); ?>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (!empty($komentar)): ?>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Informasi</th>
                        <th>Pengguna</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($komentar as $k): ?>
                    <tr>
                        <td><?= htmlspecialchars($k['judul']); ?></td>
                        <td><?= htmlspecialchars($k['nama_lengkap']); ?></td>
                        <td><?= nl2br(htmlspecialchars($k['konten'])); ?></td>
                        <td><?= date('d M Y H:i', strtotime($k['dibuat_pada'])); ?></td>
                        <td>
                            <a href="manage-komentar.php?action=delete&id=<?= (int)$k['id_komentar']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin ingin menghapus komentar ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Tidak ada komentar.</div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>