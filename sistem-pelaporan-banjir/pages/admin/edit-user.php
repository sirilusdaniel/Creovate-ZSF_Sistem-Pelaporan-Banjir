<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('admin');

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: manage-users.php');
    exit();
}

$userId = (int) $_GET['id'];
$user = getUserById($userId);

if (!$user) {
    header('Location: manage-users.php');
    exit();
}

$pageTitle = 'Edit Pengguna';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaLengkap   = trim($_POST['nama_lengkap']);
    $email         = trim($_POST['email']);
    $role          = $_POST['role'];
    $nomorTelepon  = trim($_POST['nomor_telepon'] ?? '');
    $alamat        = trim($_POST['alamat'] ?? '');

    $errors = [];

    if ($namaLengkap === '') {
        $errors[] = "Nama lengkap harus diisi";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid";
    }

    if (!in_array($role, ['admin', 'pemerintah', 'masyarakat'], true)) {
        $errors[] = "Peran tidak valid";
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pengguna WHERE email = ? AND id_pengguna != ?");
    $stmt->execute([$email, $userId]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Email sudah digunakan oleh pengguna lain";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE pengguna 
            SET nama_lengkap = ?, email = ?, peran = ?, nomor_telepon = ?, alamat = ?
            WHERE id_pengguna = ?
        ");
        $success = $stmt->execute([
            $namaLengkap,
            $email,
            $role,
            $nomorTelepon,
            $alamat,
            $userId
        ]);

        if ($success) {
            $_SESSION['success_message'] = "Pengguna berhasil diperbarui";
            header('Location: manage-users.php');
            exit();
        } else {
            $errors[] = "Terjadi kesalahan saat memperbarui pengguna.";
        }
    }
}

include '../../includes/header.php';
?>

<div class="row animate-on-scroll">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0"><i class="fas fa-user-edit me-2"></i> Edit Pengguna</h4>
            </div>
            <div class="card-body">

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="edit-user.php?id=<?= $userId ?>" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_lengkap"
                                   value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['nama_pengguna']) ?>" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Peran</label>
                            <select class="form-select" name="role" required>
                                <option value="masyarakat" <?= $user['peran']=='masyarakat' ? 'selected' : '' ?>>Masyarakat</option>
                                <option value="pemerintah" <?= $user['peran']=='pemerintah' ? 'selected' : '' ?>>Pemerintah</option>
                                <option value="admin" <?= $user['peran']=='admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" name="nomor_telepon"
                                   value="<?= htmlspecialchars($user['nomor_telepon'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="alamat" rows="3"><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="manage-users.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>

                <hr>

                <div class="text-end">
                    <a href="change-password.php?id=<?= $userId ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-key me-1"></i> Ubah Kata Sandi
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>