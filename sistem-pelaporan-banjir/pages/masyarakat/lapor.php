<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
requireRole('masyarakat');

$pageTitle = 'Lapor Banjir';
$pageSpecificJS = 'map.js';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $judul      = trim($_POST['judul']);
    $latitude   = $_POST['latitude'];
    $longitude  = $_POST['longitude'];
    $deskripsi  = trim($_POST['deskripsi']);
    $foto       = $_FILES['foto'] ?? null;

    if (empty($judul) || empty($deskripsi)) {
        $_SESSION['error_message'] = "Judul dan deskripsi harus diisi.";
    } else {
        $result = createReport($_SESSION['user_id'], $judul, $latitude, $longitude, $deskripsi, $foto);

        if ($result) {
            $_SESSION['success_message'] = "Laporan berhasil dikirim!";
            header('Location: home.php');
            exit();
        } else {
            $_SESSION['error_message'] = "Gagal mengirim laporan. Silakan coba lagi.";
        }
    }
}

include '../../includes/header.php';
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<div class="row animate-on-scroll">
    <div class="col-md-12">

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0">
                    <i class="fas fa-map-marked-alt me-2"></i> Buat Laporan Baru
                </h4>
            </div>

            <div class="card-body">

                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger"><?= $_SESSION['error_message']; ?></div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php endif; ?>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Pilih lokasi kejadian pada peta. Anda dapat menggeser dan memperbesar peta.
                </div>

                <div id="map" class="mb-4" style="height: 400px; border-radius:8px; overflow:hidden;"></div>

                <form action="lapor.php" method="POST" enctype="multipart/form-data">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" id="latitude" name="latitude" class="form-control" readonly required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" id="longitude" name="longitude" class="form-control" readonly required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <button type="button" id="getLocationBtn" class="btn btn-secondary">
                            <i class="fas fa-location-arrow me-2"></i> Gunakan Lokasi Saya
                        </button>

                        <button type="button" id="confirmLocationBtn" class="btn btn-primary" disabled>
                            <i class="fas fa-check-circle me-2"></i> Konfirmasi Lokasi
                        </button>
                    </div>

                    <div id="reportFormContainer" style="display:none;">

                        <div class="mb-3">
                            <label class="form-label">Judul Laporan</label>
                            <input type="text" name="judul" id="judul" class="form-control" required
                                   placeholder="Contoh: Banjir di Jalan Raya Cileunyi">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Lengkap</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4"
                                      class="form-control"
                                      placeholder="Jelaskan kondisi kejadian secara detail..."
                                      required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Foto (Opsional)</label>
                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                            <small class="text-muted">Format JPG/PNG • Maksimal 2MB</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Laporan
                        </button>

                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<script>
let map;
let marker;
let confirmed = false;

document.addEventListener('DOMContentLoaded', function() {

    const defaultLat = -6.2088;
    const defaultLng = 106.8456;

    map = L.map('map').setView([defaultLat, defaultLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19
    }).addTo(map);

    map.on('click', function(e) {
        if (!confirmed) {
            placeMarker(e.latlng);
            updateCoords(e.latlng.lat, e.latlng.lng);
            document.getElementById('confirmLocationBtn').disabled = false;
        }
    });

    document.getElementById('getLocationBtn').addEventListener('click', function() {

        if (!navigator.geolocation) {
            Swal.fire('Gagal', 'Browser tidak mendukung geolokasi.', 'error');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            position => {
                const latlng = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                placeMarker(latlng);
                updateCoords(latlng.lat, latlng.lng);
                map.setView(latlng, 16);
                document.getElementById('confirmLocationBtn').disabled = false;
            },
            () => {
                Swal.fire('Gagal', 'Tidak dapat mengambil lokasi. Pastikan izin lokasi aktif.', 'error');
            }
        );

    });

    document.getElementById('confirmLocationBtn').addEventListener('click', function() {

        confirmed = true;
        this.disabled = true;
        document.getElementById('getLocationBtn').disabled = true;

        document.getElementById('reportFormContainer').style.display = 'block';
        document.getElementById('reportFormContainer').scrollIntoView({ behavior: 'smooth' });

        Swal.fire({
            icon: 'success',
            title: 'Lokasi dikonfirmasi',
            text: 'Silakan isi detail laporan.',
            timer: 1500,
            showConfirmButton: false
        });
    });

});

function placeMarker(latlng) {
    if (marker) map.removeLayer(marker);
    marker = L.marker(latlng).addTo(map);
}

function updateCoords(lat, lng) {
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;
}
</script>

<?php include '../../includes/footer.php'; ?>