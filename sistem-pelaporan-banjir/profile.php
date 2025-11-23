<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();

// Ambil data user sekarang
$user = currentUser();
$pageTitle = 'Profil Saya';

$error = null;

// Clean input sederhana
function clean($v) { 
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8'); 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $namaLengkap   = trim($_POST['nama_lengkap']);
    $email         = trim($_POST['email']);
    $nomorTelepon  = trim($_POST['nomor_telepon']);
    $alamat        = trim($_POST['alamat']);

    // VALIDASI
    if (empty($namaLengkap)) {
        $error = "Nama lengkap harus diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    }

    // PROSES FOTO PROFIL
    $fotoProfil = $user['foto_profil'];

    if (!$error && !empty($_FILES['foto_profil']['name']) && $_FILES['foto_profil']['error'] === UPLOAD_ERR_OK) {

        $file = $_FILES['foto_profil'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        // MIME asli
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedExt  = ['jpg', 'jpeg', 'png'];
        $allowedMime = ['image/jpeg', 'image/png'];

        if (!in_array($ext, $allowedExt) || !in_array($mime, $allowedMime)) {
            $error = "File harus JPG atau PNG.";
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $error = "Ukuran maksimum 2MB.";
        } else {

            $filename = "profile_" . $user['id_pengguna'] . "_" . time() . "." . $ext;
            $target   = UPLOAD_PROFILE . $filename;

            if (move_uploaded_file($file['tmp_name'], $target)) {

                // Hapus foto lama jika ada
                if (!empty($fotoProfil)) {
                    $oldPath = UPLOAD_PROFILE . $fotoProfil;
                    if (file_exists($oldPath)) unlink($oldPath);
                }

                $fotoProfil = $filename;
            } else {
                $error = "Gagal mengunggah foto.";
            }
        }
    }

    // UPDATE DATABASE jika tidak ada error
    if (!$error) {
        $stmt = $pdo->prepare("
            UPDATE pengguna SET 
                nama_lengkap = ?, 
                email = ?, 
                nomor_telepon = ?, 
                alamat = ?, 
                foto_profil = ?
            WHERE id_pengguna = ?
        ");

        $result = $stmt->execute([
            $namaLengkap,
            $email,
            $nomorTelepon,
            $alamat,
            $fotoProfil,
            $user['id_pengguna']
        ]);

        if ($result) {
            $_SESSION['success_message'] = "Profil berhasil diperbarui!";
            header("Location: profile.php");
            exit;
        } else {
            $error = "Gagal memperbarui profil (DB error).";
        }
    }
}

include 'includes/header.php';
?>
<div class="row animate-on-scroll">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0">
                    <i class="fas fa-user-circle me-2"></i> Profil Saya
                </h4>
            </div>

            <div class="card-body">

                <?php if (!empty($_SESSION['success_message'])): ?>
                    <div class="alert alert-success">
                        <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">

                        <!-- Foto Profil -->
                        <div class="col-md-4 text-center mb-4">
                            <img src="<?= BASE_URL . '/' . ($user['foto_profil'] ? UPLOAD_PROFILE . $user['foto_profil'] : 'assets/images/profil/default.png'); ?>"
                                 class="profile-img mb-3" id="profile-preview">

                            <label class="form-label">Ubah Foto Profil</label>
                            <input type="file" class="form-control" name="foto_profil" accept="image/*">
                            <small class="text-muted">Maks 2MB (JPG/PNG)</small>
                        </div>

                        <div class="col-md-8">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control"
                                           value="<?= clean($user['nama_lengkap']); ?>" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Pengguna</label>
                                    <input type="text" class="form-control"
                                           value="<?= clean($user['nama_pengguna']); ?>" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control"
                                       value="<?= clean($user['email']); ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor Telepon</label>
                                    <input type="text" name="nomor_telepon" class="form-control"
                                           value="<?= clean($user['nomor_telepon'] ?? ''); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Peran</label>
                                    <input type="text" class="form-control"
                                           value="<?= ucfirst($user['peran']); ?>" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3"><?= clean($user['alamat'] ?? ''); ?></textarea>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="change-password.php" class="btn btn-outline-secondary">Ubah Kata Sandi</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>

                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
