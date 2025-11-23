<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('masyarakat');

$pageTitle = 'Informasi Banjir';
include '../../includes/header.php';

$informations = getAllInformations();
?>

<div class="container py-4">
    <div class="row">
        <div class="col-md-12">

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-newspaper me-2"></i> Artikel & Informasi Terkini
                    </h4>
                </div>

                <div class="card-body">

                    <?php if (!empty($informations)): ?>
                        <?php foreach ($informations as $info): ?>
                        
                        <div class="mb-5" id="info-<?= $info['id_informasi']; ?>">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="text-primary mb-0"><?= htmlspecialchars($info['judul']); ?></h5>
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    <?= date('d M Y H:i', strtotime($info['dibuat_pada'])); ?>
                                </small>
                            </div>

                            <?php if (!empty($info['path_foto'])): ?>
                            <div class="mb-3">
                                <img src="<?= BASE_URL . '/' . UPLOAD_INFORMASI . $info['path_foto']; ?>"
                                     class="img-fluid rounded"
                                     alt="<?= htmlspecialchars($info['judul']); ?>">
                            </div>
                            <?php endif; ?>

                            <div class="mb-4">
                                <?= nl2br(htmlspecialchars($info['konten'])); ?>
                            </div>

                            <hr>

                            <h6 class="mb-3">
                                <i class="fas fa-comments me-2"></i> Komentar
                            </h6>

                            <div id="comment-list-<?= $info['id_informasi']; ?>">

                                <?php 
                                $comments = getCommentsForInformation($info['id_informasi']);

                                if (!empty($comments)):
                                    foreach ($comments as $comment):
                                        $commentUser = getUserById($comment['id_pengguna']);
                                ?>

                                <div class="card mb-2">
                                    <div class="card-body">

                                        <div class="d-flex">

                                            <?php
                                            $fotoProfil = (!empty($commentUser['foto_profil']) && preg_match('/^[\w\-.]+$/', $commentUser['foto_profil']))
                                                ? BASE_URL . '/' . UPLOAD_PROFILE . $commentUser['foto_profil']
                                                : BASE_URL . '/assets/images/profil/default.png';
                                            ?>

                                            <img src="<?= $fotoProfil; ?>"
                                                 class="rounded-circle me-3"
                                                 width="40" height="40"
                                                 alt="Foto Profil">

                                            <div>
                                                <h6 class="mb-1"><?= htmlspecialchars($commentUser['nama_lengkap']); ?></h6>
                                                <p class="mb-1 small text-muted">
                                                    <?= date('d M Y H:i', strtotime($comment['dibuat_pada'])); ?>
                                                </p>
                                                <p class="mb-0"><?= nl2br(htmlspecialchars($comment['konten'])); ?></p>
                                            </div>

                                        </div>

                                    </div>
                                </div>

                                <?php endforeach; ?>

                                <?php else: ?>
                                    <div class="alert alert-info">Belum ada komentar.</div>
                                <?php endif; ?>

                            </div>

                            <div class="mt-3">
                                <div class="card bg-light">
                                    <div class="card-body">

                                        <h6 class="card-title">Tambah Komentar</h6>

                                        <form class="comment-form" data-info-id="<?= $info['id_informasi']; ?>">
                                            <div class="mb-3">
                                                <textarea class="form-control"
                                                          rows="3"
                                                          name="komentar"
                                                          placeholder="Tulis komentar..."
                                                          maxlength="500"
                                                          required></textarea>
                                            </div>

                                            <div class="d-flex justify-content-between">
                                                <small class="text-muted">Maksimal 500 karakter</small>

                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-paper-plane me-1"></i> Kirim
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <?php endforeach; ?>
                    <?php else: ?>

                        <div class="alert alert-info">Belum ada informasi yang tersedia.</div>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<div id="alert-container" 
     style="position:fixed; top:20px; right:20px; z-index:99999; max-width:320px;"></div>

<style>
.comment-form textarea {
    border-radius: 8px;
    transition: .3s;
}
.comment-form textarea:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25);
}
.alert-slide {
    animation: slideIn .35s ease-out;
}
@keyframes slideIn {
    0% { transform: translateX(100%); opacity: 0; }
    100% { transform: translateX(0); opacity: 1; }
}
</style>

<script>
document.querySelectorAll('.comment-form').forEach(form => {

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const infoId = this.dataset.infoId;
        const textarea = this.querySelector('textarea');
        const btn = this.querySelector('button[type="submit"]');
        const text = textarea.value.trim();

        if (text.length < 3) {
            showAlert('Komentar terlalu pendek', 'warning');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Mengirim...';

        const fd = new FormData();
        fd.append('action', 'add_comment');
        fd.append('id_informasi', infoId);
        fd.append('komentar', text);

        fetch('../../includes/functions/komen.php', {
            method: 'POST',
            body: fd
        })
        .then(r => r.json())
        .then(res => {

            if (res.success) {
                showAlert('Komentar berhasil ditambahkan', 'success');
                textarea.value = '';
                setTimeout(() => location.reload(), 900);
            } else {
                showAlert(res.message || 'Gagal menambah komentar', 'danger');
            }

        })
        .catch(() => showAlert('Kesalahan koneksi', 'danger'))
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Kirim';
        });

    });

});


function showAlert(msg, type='info') {
    const alertBox = `
        <div class="alert alert-${type} alert-slide alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-1"></i> ${msg}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

    const container = document.getElementById('alert-container');
    container.innerHTML = alertBox;

    setTimeout(() => {
        const alertEl = container.querySelector('.alert');
        if (alertEl) alertEl.remove();
    }, 5000);
}
</script>

<?php include '../../includes/footer.php'; ?>