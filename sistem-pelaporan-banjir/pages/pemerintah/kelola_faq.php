<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('pemerintah');

$pageTitle = 'Kelola FAQ';

// Proses tambah FAQ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'add_faq') {
        $pertanyaan = trim($_POST['pertanyaan']);
        $jawaban    = trim($_POST['jawaban']);

        if ($pertanyaan !== '' && $jawaban !== '') {
            $stmt = $pdo->prepare("INSERT INTO faq (pertanyaan, jawaban) VALUES (?, ?)");
            $exec = $stmt->execute([$pertanyaan, $jawaban]);

            if ($exec) {
                $_SESSION['success_message'] = "FAQ berhasil ditambahkan.";
            } else {
                $_SESSION['error_message'] = "Gagal menambahkan FAQ.";
            }

        } else {
            $_SESSION['error_message'] = "Pertanyaan dan jawaban harus diisi.";
        }

        header("Location: kelola_faq.php");
        exit();
    }
}

// Proses hapus FAQ
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete') {

    $id = $_GET['id'];

    if (ctype_digit($id)) {
        $stmt = $pdo->prepare("DELETE FROM faq WHERE id_faq = ?");
        $stmt->execute([$id]);

        $_SESSION['success_message'] = "FAQ berhasil dihapus.";
    } else {
        $_SESSION['error_message'] = "ID tidak valid.";
    }

    header("Location: kelola_faq.php");
    exit();
}

// Ambil semua FAQ
$faqList = $pdo->query("SELECT * FROM faq ORDER BY id_faq DESC")->fetchAll();

include '../../includes/header.php';
?>

<div class="container py-4">

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-question-circle me-2"></i> Kelola FAQ</h4>
        </div>

        <div class="card-body">

            <!-- Alert sukses -->
            <?php if (!empty($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Alert error -->
            <?php if (!empty($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" class="mb-4">
                <input type="hidden" name="action" value="add_faq">

                <div class="mb-3">
                    <label class="form-label">Pertanyaan</label>
                    <input type="text" name="pertanyaan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jawaban</label>
                    <textarea name="jawaban" class="form-control" rows="4" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Tambah FAQ
                </button>
            </form>

            <hr>

            <h5 class="mb-3">Daftar FAQ</h5>

            <?php if (!empty($faqList)): ?>
                <div class="table-responsive">
                    <table class="table table-hover text-center align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th>Pertanyaan</th>
                                <th>Jawaban</th>
                                <th width="120px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($faqList as $faq): ?>
                            <tr>
                                <td><?= htmlspecialchars($faq['pertanyaan']); ?></td>
                                <td><?= nl2br(htmlspecialchars($faq['jawaban'])); ?></td>
                                <td>
                                    <a href="kelola_faq.php?action=delete&id=<?= $faq['id_faq']; ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus FAQ ini?');">
                                       <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>
                <div class="alert alert-info">Belum ada FAQ.</div>
            <?php endif; ?>

        </div>
    </div>

</div>

<?php include '../../includes/footer.php'; ?>