<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('admin');

// Validasi ID user
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: manage-users.php');
    exit;
}

$userId = (int) $_GET['id'];

// Ambil data user untuk ditampilkan
$user = getUserById($userId);
if (!$user) {
    header('Location: manage-users.php');
    exit;
}

$pageTitle = 'Ubah Kata Sandi';

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $errors = [];

    // Validasi password
    if (strlen($password) < 8) {
        $errors[] = "Kata sandi minimal 8 karakter";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Konfirmasi kata sandi tidak cocok";
    }

    // Jika tidak ada error → perbarui password
    if (empty($errors)) {

        $updated = updateUserPassword($userId, $password);

        if ($updated) {
            $_SESSION['success_message'] = "Kata sandi berhasil diubah";
            header('Location: manage-users.php');
            exit;
        } else {
            $errors[] = "Terjadi kesalahan saat memperbarui kata sandi, silakan coba lagi.";
        }
    }
}

include '../../includes/header.php';
?>

<div class="row animate-on-scroll">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-key me-2"></i> Ubah Kata Sandi
                </h4>
            </div>

            <div class="card-body">

                <p class="mb-4">
                    Anda akan mengubah kata sandi untuk:
                    <strong><?= htmlspecialchars($user['nama_lengkap']); ?></strong>
                </p>

                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form action="change-password.php?id=<?= $userId; ?>" method="POST">

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi Baru</label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password" 
                            name="password" 
                            required 
                            minlength="8">
                        <small class="text-muted">Minimal 8 karakter</small>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Konfirmasi Kata Sandi Baru</label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="confirm_password" 
                            name="confirm_password" 
                            required>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="manage-users.php" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>