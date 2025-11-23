<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();

// mengambil data user secara aman
$user = currentUser();
$pageTitle = 'Profil Saya';

// memproses form update data ketika dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // membersihkan input untuk mencegah data liar
    $namaLengkap   = trim($_POST['nama_lengkap'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $nomorTelepon  = trim($_POST['nomor_telepon'] ?? '');
    $alamat        = trim($_POST['alamat'] ?? '');

    // menyimpan foto lama untuk keperluan penggantian
    $fotoProfil = $user['foto_profil'];

    // memeriksa apakah ada file foto baru yang diupload
    if (!empty($_FILES['foto_profil']['name']) && $_FILES['foto_profil']['error'] === 0) {

        $file = $_FILES['foto_profil'];

        // memastikan ekstensi aman dan tidak disusupi script
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        // daftar ekstensi yang diperbolehkan
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

        // daftar mime type yang aman
        $allowedMime = ['image/jpeg', 'image/png', 'image/gif'];

        // validasi ekstensi dan tipe mime secara bersamaan
        if (in_array($ext, $allowedExt) && in_array($file['type'], $allowedMime)) {

            // membuat nama file baru yang aman
            $filename = 'profile_' . $user['id_pengguna'] . '_' . time() . '.' . $ext;

            // menentukan lokasi penyimpanan
            $targetPath = UPLOAD_PROFILE . $filename;

            // memindahkan file ke folder tujuan
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {

                // menghapus foto lama jika memang ada
                if (!empty($fotoProfil) && file_exists(UPLOAD_PROFILE . $fotoProfil)) {
                    unlink(UPLOAD_PROFILE . $fotoProfil);
                }

                // menyimpan nama file baru ke variabel
                $fotoProfil = $filename;
            }
        }
    }

    // query update memakai prepared statement agar aman dari SQL injection
    $stmt = $pdo->prepare("
        UPDATE pengguna 
        SET nama_lengkap = ?, email = ?, nomor_telepon = ?, alamat = ?, foto_profil = ?
        WHERE id_pengguna = ?
    ");

    // menjalankan query dengan parameter terikat
    $ok = $stmt->execute([
        $namaLengkap,
        $email,
        $nomorTelepon,
        $alamat,
        $fotoProfil,
        $user['id_pengguna']
    ]);

    // kondisi ketika update sukses
    if ($ok) {
        $_SESSION['success_message'] = "Profil berhasil diperbarui";

        // redirect agar form tidak terkirim ulang saat refresh halaman
        header("Location: profile.php");
        exit;
    } 
    
    // penanganan ketika gagal update data
    $error = "Gagal memperbarui profil";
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

                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success_message']); ?></div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php
                // menentukan foto profil yang akan ditampilkan
                $foto = $user['foto_profil']
                    ? UPLOAD_PROFILE . $user['foto_profil']
                    : 'assets/images/profil/default.png';

                // mengamankan jalur foto
                $safeFoto = htmlspecialchars($foto, ENT_QUOTES, 'UTF-8');
                ?>

                <form action="profile.php" method="POST" enctype="multipart/form-data">
                    <div class="row">

                        <!-- tampilan foto profil -->
                        <div class="col-md-4 text-center mb-4">
                            <img id="profile-preview" 
                                 src="<?= BASE_URL . '/' . $safeFoto; ?>" 
                                 class="profile-img mb-3">
                            
                            <label class="form-label">Ubah Foto Profil</label>
                            <input type="file" 
                                   class="form-control" 
                                   name="foto_profil" 
                                   accept="image/*">
                        </div>

                        <div class="col-md-8">

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" 
                                           name="nama_lengkap" 
                                           class="form-control" 
                                           value="<?= htmlspecialchars($user['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" 
                                           class="form-control" 
                                           readonly 
                                           value="<?= htmlspecialchars($user['nama_pengguna'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" 
                                       name="email" 
                                       class="form-control" 
                                       value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor Telepon</label>
                                    <input type="text" 
                                           name="nomor_telepon" 
                                           class="form-control" 
                                           value="<?= htmlspecialchars($user['nomor_telepon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Peran</label>
                                    <input type="text" 
                                           class="form-control" 
                                           readonly 
                                           value="<?= htmlspecialchars(ucfirst($user['peran']), ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" 
                                          class="form-control" 
                                          rows="3"><?= htmlspecialchars($user['alamat'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>

                            <div class="d-flex justify-content-end">
                                <a href="change-password.php" class="btn btn-outline-secondary me-2">Ubah Password</a>
                                <button class="btn btn-primary">Simpan</button>
                            </div>

                        </div>

                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>