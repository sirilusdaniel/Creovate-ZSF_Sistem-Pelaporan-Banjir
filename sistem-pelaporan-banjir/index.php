<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// membuat token csrf untuk form
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// redirect otomatis jika sudah login
if (!empty($_SESSION['user_id'])) {
    $role = $_SESSION['user_role'] ?? '';
    if ($role === 'admin') {
        header('Location: ' . BASE_URL . '/pages/admin/dashboard.php');
        exit;
    } elseif ($role === 'pemerintah') {
        header('Location: ' . BASE_URL . '/pages/pemerintah/dashboard.php');
        exit;
    } elseif ($role === 'masyarakat') {
        header('Location: ' . BASE_URL . '/pages/masyarakat/home.php');
        exit;
    } else {
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

// fungsi escape aman untuk html
function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// menyiapkan judul halaman aman
$pageTitle = 'Peta Pelaporan Banjir';

// menyiapkan variabel js aman untuk digunakan di client
$safeBaseUrl = esc(BASE_URL);
$uploadLaporanRel = 'assets/images/uploads/laporan/'; // menyesuaikan konstanta upload agar seragam
$safeUploadLaporanRel = esc($uploadLaporanRel);
$csrfToken = esc($_SESSION['csrf_token']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pelaporan Banjir - <?php echo esc($pageTitle); ?></title>

    <!-- css vendor utama -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- css custom -->
    <link rel="stylesheet" href="<?php echo $safeBaseUrl; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $safeBaseUrl; ?>/assets/css/index.css">

    <style>
    /* mengatur prioritas tumpukan layer */
    .modal { z-index: 3000 !important; }
    .swal2-container { z-index: 4000 !important; }
    .auth-overlay { z-index: 1500 !important; }
    .loading-overlay { z-index: 1200 !important; }
    #map { width: 100%; height: calc(100vh - 70px); }
    </style>

    <script>
    // menyiapkan konstanta global aman untuk dipakai di javascript
    const BASE_URL = "<?php echo $safeBaseUrl; ?>";
    const UPLOAD_LAPORAN_PATH = "<?php echo $safeUploadLaporanRel; ?>";
    const CSRF_TOKEN = "<?php echo $csrfToken; ?>";
    </script>
</head>
<body>

    <!-- navbar utama -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color:#27667B;">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo $safeBaseUrl; ?>">
                <img src="<?php echo $safeBaseUrl; ?>/assets/images/LogoRPL.jpg" alt="Logo" class="me-2" width="40">
                LaporceAir
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- saat user belum login maka hanya tampil tombol login dan daftar -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto"></ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#" id="showLoginForm"><i class="fas fa-sign-in-alt me-1"></i> Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" id="showRegisterForm"><i class="fas fa-user-plus me-1"></i> Daftar</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- konten utama peta -->
    <main class="flex-grow-1">
        <div id="map"></div>

        <!-- kontrol filter status marker -->
        <div class="map-controls">
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="toggleValid" checked>
                <label class="form-check-label" for="toggleValid">Valid</label>
            </div>
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="toggleFiktif" checked>
                <label class="form-check-label" for="toggleFiktif">Fiktif</label>
            </div>
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="toggleMenunggu" checked>
                <label class="form-check-label" for="toggleMenunggu">Menunggu</label>
            </div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="toggleDitanggapi" checked>
                <label class="form-check-label" for="toggleDitanggapi">Ditanggapi</label>
            </div>
        </div>

        <!-- tombol lokasi pengguna -->
        <div class="user-location">
            <button id="locateMe" class="btn btn-primary rounded-circle" style="width: 50px; height: 50px;">
                <i class="bi bi-geo-alt-fill"></i>
            </button>
        </div>

        <!-- overlay login -->
        <div class="auth-overlay" id="loginOverlay" aria-hidden="true">
            <div class="auth-container">
                <div class="auth-header">
                    <h5><i class="bi bi-box-arrow-in-right"></i> Login</h5>
                    <button class="auth-close" id="closeLogin" aria-label="Tutup">&times;</button>
                </div>
                <div class="auth-body">
                    <form id="loginForm" autocomplete="off" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <div class="mb-3">
                            <label for="loginUsername" class="form-label">Nama Pengguna atau Email</label>
                            <input type="text" class="form-control" id="loginUsername" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Kata Sandi</label>
                            <input type="password" class="form-control" id="loginPassword" name="password" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">Ingat saya</label>
                        </div>
                        <div class="terms-container mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="agreeTermsLogin" required>
                                <label class="form-check-label" for="agreeTermsLogin">Saya setuju dengan <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Syarat dan Ketentuan</a></label>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <p class="mb-1">Belum punya akun? <a href="#" id="switchToRegister">Daftar disini</a></p>
                        <p class="mb-0"><a href="<?php echo $safeBaseUrl; ?>/forgot_password.php">Lupa kata sandi?</a></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- overlay register -->
        <div class="auth-overlay" id="registerOverlay" aria-hidden="true">
            <div class="auth-container">
                <div class="auth-header">
                    <h5><i class="bi bi-person-plus"></i> Daftar Akun</h5>
                    <button class="auth-close" id="closeRegister" aria-label="Tutup">&times;</button>
                </div>
                <div class="auth-body">
                    <form id="registerForm" autocomplete="off" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">Nama Pengguna</label>
                                <input type="text" class="form-control" id="username" name="username" minlength="5" required>
                                <small class="text-muted">Minimal 5 karakter</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Kata Sandi</label>
                                <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                                <small class="text-muted">Minimal 8 karakter</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Kata Sandi</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Daftar</button>
                        </div>
                        <div class="terms-container mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="agreeTermsRegister" required>
                                <label class="form-check-label" for="agreeTermsRegister">Saya setuju dengan <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Syarat dan Ketentuan</a></label>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <p class="mb-0">Sudah punya akun? <a href="#" id="switchToLogin">Login disini</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- modal syarat dan ketentuan -->
        <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="termsModalLabel">Syarat dan Ketentuan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="terms-content" style="max-height: 60vh; overflow-y: auto;">
                            <h4 class="mb-4">Ketentuan Penggunaan Sistem Pelaporan Banjir</h4>
                            <div class="mb-4"><h5>1. Penggunaan Sistem</h5><p>Sistem ini hanya digunakan untuk pelaporan kejadian banjir yang valid. Pengguna dilarang menggunakan sistem untuk:</p><ul><li>Melaporkan kejadian palsu atau tidak benar</li><li>Menyebarkan informasi menyesatkan</li><li>Kegiatan ilegal atau melanggar hukum</li></ul></div>
                            <div class="mb-4"><h5>2. Akun Pengguna</h5><p>Pengguna bertanggung jawab penuh atas:</p><ul><li>Kerahasiaan informasi akun dan kata sandi</li><li>Segala aktivitas yang terjadi di bawah akun pengguna</li><li>Keakuratan informasi yang diberikan saat pendaftaran</li></ul></div>
                            <div class="mb-4"><h5>3. Konten Pelaporan</h5><p>Setiap pelaporan harus:</p><ul><li>Memuat informasi yang akurat dan dapat dipertanggungjawabkan</li><li>Dilengkapi dengan bukti foto yang valid jika memungkinkan</li><li>Tidak mengandung konten yang bersifat pribadi atau sensitif</li></ul><p class="text-danger">Pelaporan palsu akan berakibat pada penangguhan akun.</p></div>
                            <div class="mb-4"><h5>4. Privasi Data</h5><p>Data pribadi pengguna akan:</p><ul><li>Diproses sesuai dengan kebijakan privasi kami</li><li>Digunakan hanya untuk keperluan sistem pelaporan banjir</li><li>Tidak dibagikan ke pihak ketiga tanpa izin kecuali diminta oleh hukum</li></ul></div>
                            <div class="mb-4"><h5>5. Pembatasan Tanggung Jawab</h5><p>Pengelola sistem tidak bertanggung jawab atas:</p><ul><li>Kerugian yang timbul akibat penggunaan sistem di luar tujuan semestinya</li><li>Ketidakakuratan data yang dilaporkan oleh pengguna</li><li>Masalah teknis di luar kendali pengelola</li></ul></div>
                            <div class="alert alert-info mt-4"><p class="mb-0">Dengan melanjutkan penggunaan sistem ini, Anda menyetujui semua syarat dan ketentuan di atas. Kebijakan ini dapat berubah sewaktu waktu dan pengguna akan diberitahu tentang perubahan penting.</p></div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Saya Mengerti</button></div>
                </div>
            </div>
        </div>

        <!-- overlay loading -->
        <div class="loading-overlay position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex justify-content-center align-items-center d-none">
            <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
            <span class="ms-2 text-white">Memuat data laporan...</span>
        </div>
    </main>

    <!-- js vendor utama -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <!-- bootstrap bundle dimuat dari footer.php agar tidak ganda -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    // inisialisasi peta dengan view ke indonesia
    const map = L.map('map').setView([-2.5489, 118.0149], 5);

    // menambahkan tile layer dari openstreetmap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // menyiapkan layer untuk marker
    const markersLayer = L.layerGroup().addTo(map);
    const loadingOverlay = document.querySelector('.loading-overlay');
    let userLocationMarker = null;

    // membuat icon kustom untuk tiap status
    function createCustomIcon(status) {
        let iconColor;
        switch (status) {
            case 'valid': iconColor = '#28a745'; break;
            case 'fiktif': iconColor = '#dc3545'; break;
            case 'menunggu': iconColor = '#ffc107'; break;
            case 'ditanggapi': iconColor = '#17a2b8'; break;
            default: iconColor = '#6c757d';
        }
        return L.divIcon({
            className: `custom-marker status-${status}`,
            html: `<div style="background-color:${iconColor}; width: 24px; height: 24px; border-radius: 50%; border: 2px solid white; display: flex; align-items: center; justify-content: center;">
                     <i class="bi bi-exclamation-lg" style="color:white; font-size: 12px;"></i>
                   </div>`,
            iconSize: [24, 24],
            iconAnchor: [12, 12]
        });
    }

    // memuat data laporan dari api get_reports.php
    async function loadReports() {
        loadingOverlay.classList.remove('d-none');
        try {
            const response = await fetch('get_reports.php', {
                method: 'GET',
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) throw new TypeError('Respon server bukan JSON');

            const data = await response.json();

            if (Array.isArray(data) === false) {
                if (data && data.message === 'No reports found') {
                    Swal.fire({ icon: 'info', title: 'Tidak ada laporan', text: 'Belum ada laporan banjir yang ditemukan' });
                    return;
                }
                throw new Error('Format data tidak sesuai');
            }

            markersLayer.clearLayers();

            data.forEach(report => {
                const status = String(report.status || '').toLowerCase();
                const lat = Number(report.latitude);
                const lng = Number(report.longitude);
                if (Number.isFinite(lat) && Number.isFinite(lng)) {
                    const marker = L.marker([lat, lng], { icon: createCustomIcon(status) }).addTo(markersLayer);

                    const dt = new Date(report.dibuat_pada);
                    const formattedDate = isNaN(dt.getTime())
                        ? '-'
                        : dt.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });

                    // konten popup diamankan dengan encoding dari server, jadi langsung dipakai
                    let popupContent = `
                        <div class="info-header">Laporan Banjir #${String(report.id_laporan).padStart(6, '0')}</div>
                        <div class="info-content">
                            <p><strong>Pelapor:</strong> ${report.nama_lengkap}</p>
                            <p><strong>Tanggal:</strong> ${formattedDate}</p>
                            <p><strong>Status:</strong> <span class="status-badge status-${status}">${status.charAt(0).toUpperCase() + status.slice(1)}</span></p>
                            <p><strong>Judul:</strong> ${report.judul}</p>
                            <p><strong>Deskripsi:</strong> ${report.deskripsi}</p>
                    `;

                    if (report.path_foto) {
                        const safeFile = encodeURIComponent(String(report.path_foto));
                        const imgUrl = `${BASE_URL}/${UPLOAD_LAPORAN_PATH}${safeFile}`;
                        popupContent += `
                            <p><strong>Foto:</strong></p>
                            <img src="${imgUrl}" class="img-fluid rounded" style="max-height:150px;" loading="lazy" referrerpolicy="no-referrer">
                        `;
                    }

                    popupContent += `</div>`;
                    marker.bindPopup(popupContent, { maxWidth: 320 });

                    const toggleElement = document.getElementById(`toggle${status.charAt(0).toUpperCase() + status.slice(1)}`);
                    if (toggleElement && !toggleElement.checked) {
                        const el = marker.getElement();
                        if (el) el.style.display = 'none';
                    }
                }
            });

        } catch (err) {
            console.error('Error fetching reports:', err);
            Swal.fire({ icon: 'error', title: 'Gagal memuat data', text: `Gagal memuat data laporan: ${err.message}` });
        } finally {
            loadingOverlay.classList.add('d-none');
        }
    }

    // mengatur filter tampil marker
    function setupToggleControls() {
        document.querySelectorAll('.form-check-input').forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const status = this.id.replace('toggle', '').toLowerCase();
                markersLayer.eachLayer(layer => {
                    if (layer.options.icon && layer.options.icon.options.className.includes(`status-${status}`)) {
                        const el = layer.getElement();
                        if (el) el.style.display = this.checked ? '' : 'none';
                    }
                });
            });
        });
    }

    // menyiapkan tombol lokasi pengguna
    function setupLocationButton() {
        document.getElementById('locateMe')?.addEventListener('click', function () {
            if (!navigator.geolocation) {
                Swal.fire({ icon: 'error', title: 'Tidak didukung', text: 'Geolocation tidak didukung oleh browser Anda' });
                return;
            }
            navigator.geolocation.getCurrentPosition(
                pos => {
                    const { latitude, longitude } = pos.coords;
                    if (userLocationMarker) map.removeLayer(userLocationMarker);
                    userLocationMarker = L.marker([latitude, longitude], {
                        icon: L.divIcon({
                            className: 'user-location-marker',
                            html: `<div style="background-color:#007bff; width: 24px; height: 24px; border-radius: 50%; border: 2px solid white; display: flex; align-items: center; justify-content: center;">
                                     <i class="bi bi-person-fill" style="color:white; font-size: 12px;"></i>
                                   </div>`,
                            iconSize: [24, 24],
                            iconAnchor: [12, 12]
                        })
                    }).addTo(map);
                    userLocationMarker.bindPopup(`<b>Lokasi Anda Saat Ini</b><br>Lat: ${latitude.toFixed(6)}, Lng: ${longitude.toFixed(6)}`).openPopup();
                    map.setView([latitude, longitude], 15);
                },
                err => {
                    console.error('Error getting location:', err);
                    Swal.fire({ icon: 'error', title: 'Gagal mendapatkan lokasi', text: err.message });
                },
                { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
            );
        });
    }

    // mengelola form login dan register
    function setupAuthForms() {
        const mapElement = document.getElementById('map');
        const loginOverlay = document.getElementById('loginOverlay');
        const registerOverlay = document.getElementById('registerOverlay');

        // membuka popup login dan daftar
        document.getElementById('showLoginForm')?.addEventListener('click', e => { e.preventDefault(); mapElement.classList.add('map-dimmed'); loginOverlay.classList.add('active'); });
        document.getElementById('showRegisterForm')?.addEventListener('click', e => { e.preventDefault(); mapElement.classList.add('map-dimmed'); registerOverlay.classList.add('active'); });

        // menutup popup login dan daftar
        document.getElementById('closeLogin')?.addEventListener('click', () => { mapElement.classList.remove('map-dimmed'); loginOverlay.classList.remove('active'); });
        document.getElementById('closeRegister')?.addEventListener('click', () => { mapElement.classList.remove('map-dimmed'); registerOverlay.classList.remove('active'); });

        // berpindah antar popup
        document.getElementById('switchToRegister')?.addEventListener('click', e => { e.preventDefault(); loginOverlay.classList.remove('active'); registerOverlay.classList.add('active'); });
        document.getElementById('switchToLogin')?.addEventListener('click', e => { e.preventDefault(); registerOverlay.classList.remove('active'); loginOverlay.classList.add('active'); });

        // menutup saat klik area luar
        [loginOverlay, registerOverlay].forEach(overlay => {
            overlay.addEventListener('click', function (e) {
                if (e.target === this) {
                    mapElement.classList.remove('map-dimmed');
                    this.classList.remove('active');
                }
            });
        });

        // proses submit login
        document.getElementById('loginForm')?.addEventListener('submit', async function (e) {
            e.preventDefault();

            // validasi syarat ketentuan
            if (!document.getElementById('agreeTermsLogin').checked) {
                Swal.fire({ icon: 'error', title: 'Perhatian', text: 'Anda harus menyetujui syarat dan ketentuan' });
                return;
            }

            try {
                const formData = new FormData(this);
                const response = await fetch(`${BASE_URL}/includes/login_process.php`, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });
                const text = await response.text();

                // parsing json aman
                let data;
                try { data = JSON.parse(text); } catch (err) {
                    throw new Error('Respon server tidak valid');
                }

                if (data && data.success) {
                    let timerInterval;
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil',
                        html: `Anda akan diarahkan dalam <b></b> detik.`,
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        didOpen: () => {
                            const b = Swal.getHtmlContainer().querySelector('b');
                            timerInterval = setInterval(() => { b.textContent = (Swal.getTimerLeft() / 1000).toFixed(0); }, 100);
                        },
                        willClose: () => {
                            clearInterval(timerInterval);
                            window.location.href = data.redirect || (BASE_URL + '/index.php');
                        }
                    });
                } else {
                    const msg = data && data.message ? String(data.message) : 'Nama pengguna atau kata sandi salah';
                    Swal.fire({ icon: 'error', title: 'Login Gagal', html: msg });
                }

            } catch (err) {
                console.error('Login error:', err);
                Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'Terjadi kesalahan saat login' });
            }
        });

        // proses submit register
        document.getElementById('registerForm')?.addEventListener('submit', async function (e) {
            e.preventDefault();

            // validasi syarat ketentuan
            if (!document.getElementById('agreeTermsRegister').checked) {
                Swal.fire({ icon: 'error', title: 'Perhatian', text: 'Anda harus menyetujui syarat dan ketentuan' });
                return;
            }

            const pw = document.getElementById('password').value;
            const cpw = document.getElementById('confirm_password').value;
            if (pw !== cpw) {
                Swal.fire({ icon: 'error', title: 'Perhatian', text: 'Password dan konfirmasi tidak cocok' });
                return;
            }
            if (pw.length < 8) {
                Swal.fire({ icon: 'error', title: 'Perhatian', text: 'Password minimal 8 karakter' });
                return;
            }

            try {
                const formData = new FormData(this);
                const response = await fetch(`${BASE_URL}/includes/register_process.php`, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });
                const text = await response.text();

                // parsing json aman
                let data;
                try { data = JSON.parse(text); } catch (err) {
                    throw new Error('Server mengembalikan respons tidak valid');
                }

                if (data && data.success) {
                    let timerInterval;
                    Swal.fire({
                        icon: 'success',
                        title: 'Pendaftaran Berhasil',
                        html: `Anda akan diarahkan ke halaman login dalam <b></b> detik.`,
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        didOpen: () => {
                            const b = Swal.getHtmlContainer().querySelector('b');
                            timerInterval = setInterval(() => { b.textContent = (Swal.getTimerLeft() / 1000).toFixed(0); }, 100);
                        },
                        willClose: () => {
                            clearInterval(timerInterval);
                            window.location.href = BASE_URL + '/index.php';
                        }
                    });
                } else {
                    let errorMessage = 'Terjadi kesalahan saat mendaftar';
                    if (data && Array.isArray(data.errors) && data.errors.length > 0) {
                        errorMessage = data.errors.map(x => String(x)).join('<br>');
                    } else if (data && data.message) {
                        errorMessage = String(data.message);
                    }
                    Swal.fire({ icon: 'error', title: 'Pendaftaran Gagal', html: errorMessage });
                }

            } catch (err) {
                console.error('Register error:', err);
                Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'Terjadi kesalahan saat mendaftar' });
            }
        });
    }

    // inisialisasi saat dokumen siap
    document.addEventListener('DOMContentLoaded', function () {
        loadReports();
        setupToggleControls();
        setupLocationButton();
        setupAuthForms();
        setInterval(loadReports, 300000);
    });
    </script>

    <?php include __DIR__ . '/includes/footer.php'; ?>  
</body>
</html>