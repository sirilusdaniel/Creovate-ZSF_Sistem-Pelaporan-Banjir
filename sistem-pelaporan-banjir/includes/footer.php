</main>

<footer class="text-white py-4 mt-auto" style="background-color: #27667B;">

    <div class="container">

        <div class="row">

            <div class="col-lg-4 mb-4 mb-lg-0">

                <div class="d-flex align-items-center mb-3">

                    <?php 
                    // Mengamankan url dasar agar tidak bisa membawa script berbahaya
                    $safeBaseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
                    ?>

                    <img src="<?php echo $safeBaseUrl; ?>/assets/images/LogoRPL.jpg"
                         alt="Logo"
                         class="me-2"
                         width="40">

                    <h5 class="text-primary mb-0">LaporceAir</h5>
                </div>

                <p class="mb-3">
                    Sistem pelaporan dan pencegahan banjir terintegrasi antara masyarakat dan pemerintah.
                </p>

                <div class="social-icons">
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                </div>

            </div>

            <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
                <h6 class="text-primary mb-3">Kontak</h6>

                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Jl. Pendidikan No.15, Cibiru Wetan, Bandung
                    </li>

                    <li class="mb-2">
                        <i class="fas fa-phone me-2"></i>
                        +62 8*******
                    </li>

                    <li class="mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        info@laporceair.com
                    </li>

                    <li>
                        <i class="fas fa-clock me-2"></i>
                        Senin - Minggu, 24 Jam
                    </li>
                </ul>

            </div>

        </div>

        <hr class="my-4 bg-secondary">

        <div class="row">

            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">

                <?php 
                // Mengamankan tahun agar tidak bisa disisipi karakter aneh
                $safeYear = htmlspecialchars(date('Y'), ENT_QUOTES, 'UTF-8');
                ?>

                <p class="mb-0">
                    &copy; <?php echo $safeYear; ?> LaporceAir. All rights reserved.
                </p>
            </div>

            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0">
                    Dibangun dengan <i class="fas fa-heart text-danger"></i> untuk masyarakat
                </p>
            </div>

        </div>

    </div>

</footer>

<?php
// Mengamankan base url untuk file javascript agar tidak bisa disusupi link berbahaya
$safeJsBase = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>

<script src="<?php echo $safeJsBase; ?>/assets/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>