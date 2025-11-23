<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('admin');

$pageTitle = 'Kelola Pengguna';

$users = getAllUsers();

if (isset($_GET['action'], $_GET['id'])) {
    $action = $_GET['action'];
    $userId = $_GET['id'];

    if (!ctype_digit((string)$userId)) {
        $_SESSION['error_message'] = "ID pengguna tidak valid.";
        header('Location: manage-users.php');
        exit();
    }

    if ($userId == $_SESSION['user_id']) {
        $_SESSION['error_message'] = "Anda tidak dapat menghapus akun Anda sendiri.";
        header('Location: manage-users.php');
        exit();
    }

    if ($action === 'delete') {
        $result = deleteUser($userId);

        if ($result) {
            $_SESSION['success_message'] = "Pengguna berhasil dihapus.";
        } else {
            $detail = $_SESSION['last_error'] ?? "Tidak diketahui.";
            $_SESSION['error_message'] = "Gagal menghapus pengguna. Detail: " . $detail;
            unset($_SESSION['last_error']);
        }

        header('Location: manage-users.php');
        exit();
    }
}

include '../../includes/header.php';
?>

<div class="row animate-on-scroll">
    <div class="col-md-12">
        <div class="card">

            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-users-cog me-2"></i> Kelola Pengguna
                    </h4>
                    <a href="add-user.php" class="btn btn-primary">
                        <i class="fas fa-user-plus me-1"></i> Tambah Pengguna
                    </a>
                </div>
            </div>

            <div class="card-body">

                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success_message']); ?></div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error_message']); ?></div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php endif; ?>

                <?php if (!empty($users)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Peran</th>
                                    <th>Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td><?= $u['id_pengguna']; ?></td>
                                        <td><?= htmlspecialchars($u['nama_lengkap']); ?></td>
                                        <td><?= htmlspecialchars($u['nama_pengguna']); ?></td>
                                        <td><?= htmlspecialchars($u['email']); ?></td>

                                        <td>
                                            <span class="badge 
                                                <?= $u['peran'] === 'admin' ? 'bg-danger' :
                                                   ($u['peran'] === 'pemerintah' ? 'bg-primary' : 'bg-secondary'); ?>">
                                                <?= ucfirst($u['peran']); ?>
                                            </span>
                                        </td>

                                        <td><?= date('d M Y', strtotime($u['dibuat_pada'])); ?></td>

                                        <td>
                                            <a href="edit-user.php?id=<?= $u['id_pengguna']; ?>"
                                               class="btn btn-sm btn-primary">
                                               <i class="fas fa-edit"></i>
                                            </a>

                                            <?php if ($u['id_pengguna'] != $_SESSION['user_id']): ?>
                                                <a href="manage-users.php?action=delete&id=<?= $u['id_pengguna']; ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Hapus pengguna ini?');">
                                                   <i class="fas fa-trash-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>

                        </table>
                    </div>

                <?php else: ?>
                    <div class="alert alert-info">Belum ada pengguna terdaftar.</div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>