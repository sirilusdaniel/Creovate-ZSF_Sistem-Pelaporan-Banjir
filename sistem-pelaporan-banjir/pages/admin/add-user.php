<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('admin');

$pageTitle = 'Tambah Pengguna';

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $namaLengkap   = trim($_POST['nama_lengkap'] ?? '');
    $username      = trim($_POST['username'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $password      = $_POST['password'] ?? '';
    $confirmPass   = $_POST['confirm_password'] ?? '';
    $role          = $_POST['role'] ?? '';
    $nomorTelepon  = trim($_POST['nomor_telepon'] ?? '');
    $alamat        = trim($_POST['alamat'] ?? '');

    $errors = [];

    // Validasi nama
    if ($namaLengkap === '') {
        $errors[] = "Nama lengkap harus diisi";
    }

    // Validasi username
    if ($username === '') {
        $errors[] = "Nama pengguna harus diisi";
    } elseif (!preg_match('/^[a-zA-Z0-9_]{5,}$/', $username)) {
        $errors[] = "Nama pengguna minimal 5 karakter dan hanya boleh huruf, angka, dan underscore";
    }

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }

    // Validasi password
    if (strlen($password) < 8) {
        $errors[] = "Kata sandi minimal 8 karakter";
    }
    if ($password !== $confirmPass) {
        $errors[] = "Konfirmasi kata sandi tidak cocok";
    }

    // Validasi role
    $validRoles = ['admin', 'pemerintah', 'masyarakat'];
    if (!in_array($role, $validRoles, true)) {
        $errors[] = "Peran tidak valid";
    }

    // Cek username / email sudah ada
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pengguna WHERE nama_pengguna = ? OR email = ?");
    $stmt->execute([$username, $email]);

    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Nama pengguna atau email sudah digunakan";
    }

    // Jika tidak ada error → simpan pengguna
    if (empty($errors)) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO pengguna 
            (nama_lengkap, nama_pengguna, email, kata_sandi, peran, nomor_telepon, alamat)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $ok = $stmt->execute([
            $namaLengkap,
            $username,
            $email,
            $hashedPassword,
            $role,
            $nomorTelepon,
            $alamat
        ]);

        if ($ok) {
            $_SESSION['success_message'] = "Pengguna baru berhasil ditambahkan";
            header("Location: manage-users.php");
            exit;
        } else {
            $errors[] = "Terjadi kesalahan saat menambahkan pengguna";
        }
    }
}

include '../../includes/header.php';
?>

<div class="row animate-on-scroll">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-user-plus me-2"></i> Tambah Pengguna Baru
                </h4>
            </div>

            <div class="card-body">

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="add-user.php" method="POST">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Nama Pengguna</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                            <small class="text-muted">Minimal 5 karakter, hanya huruf/angka/_</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <small class="text-muted">Minimal 8 karakter</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Kata Sandi</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Peran</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="masyarakat">Masyarakat</option>
                                <option value="pemerintah">Pemerintah</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="nomor_telepon" name="nomor_telepon">
                        </div>

                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="manage-users.php" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Pengguna
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>