<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('masyarakat');

$pageTitle = 'FAQ Banjir';
include '../../includes/header.php';
?>

<div class="row animate-on-scroll">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-question-circle me-2"></i> Pertanyaan yang Sering Diajukan (FAQ)
                </h4>
            </div>

            <div class="card-body">
                <?php 
                $faqs = getAllFAQs();
                
                if (!empty($faqs)):
                    foreach ($faqs as $faq):
                ?>
                <div class="faq-item">
                    <div class="faq-question">
                        <?= htmlspecialchars($faq['pertanyaan']) ?>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <?= nl2br(htmlspecialchars($faq['jawaban'])) ?>
                    </div>
                </div>
                <?php 
                    endforeach;
                else:
                ?>
                    <div class="alert alert-info">Belum ada FAQ yang tersedia.</div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<div class="row animate-on-scroll delay-1 mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-headset me-2"></i> Butuh Bantuan Lebih Lanjut?
                </h4>
            </div>
            <div class="card-body">
                <p>Jika Anda memiliki pertanyaan yang belum terjawab di FAQ, hubungi kami melalui:</p>
                <ul>
                    <li><strong>Email:</strong> info@laporceair.com</li>
                    <li><strong>WhatsApp:</strong> +62 8********</li>
                    <li><strong>Kantor:</strong> Jl. Pendidikan No.15, Cibiru Wetan, Kabupaten Bandung</li>
                </ul>
                <p>Jam operasional: 24 Jam</p>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', () => {
        q.classList.toggle('active');
        const answer = q.nextElementSibling;

        if (answer.style.maxHeight) {
            answer.style.maxHeight = null;
        } else {
            answer.style.maxHeight = answer.scrollHeight + "px";
        }

        const icon = q.querySelector('i');
        icon.classList.toggle('fa-chevron-down');
        icon.classList.toggle('fa-chevron-up');
    });
});
</script>

<?php include '../../includes/footer.php'; ?>