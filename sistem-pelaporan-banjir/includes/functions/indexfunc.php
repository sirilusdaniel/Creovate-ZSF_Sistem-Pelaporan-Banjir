<script>

// fungsi mengamankan teks agar tidak bisa menyisipkan script
function sanitize(text) {
    if (!text) return '';
    return String(text)
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// daftar status yang diperbolehkan agar tidak ada penyusupan data liar
const allowedStatus = ['valid', 'fiktif', 'menunggu', 'ditanggapi'];

// inisialisasi peta
const map = L.map('map').setView([-2.5489, 118.0149], 5);

// memuat tile map
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors',
    maxZoom: 19
}).addTo(map);

// layer marker
const markersLayer = L.layerGroup().addTo(map);
const loadingOverlay = document.querySelector('.loading-overlay');
let userLocationMarker = null;

// membuat icon marker
function createCustomIcon(status) {

    // memastikan status aman
    if (!allowedStatus.includes(status)) {
        status = 'menunggu';
    }

    let iconColor;

    switch(status) {
        case 'valid':
            iconColor = '#28a745';
            break;
        case 'fiktif':
            iconColor = '#dc3545';
            break;
        case 'menunggu':
            iconColor = '#ffc107';
            break;
        case 'ditanggapi':
            iconColor = '#17a2b8';
            break;
        default:
            iconColor = '#6c757d';
    }

    return L.divIcon({
        className: `custom-marker status-${status}`,
        html: `<div style="background-color:${iconColor}; width: 24px; height: 24px; 
                border-radius: 50%; border: 2px solid white; display: flex; 
                align-items: center; justify-content: center;">
                <i class="bi bi-exclamation-lg" style="color:white; font-size: 12px;"></i>
               </div>`,
        iconSize: [24, 24],
        iconAnchor: [12, 12]
    });
}

// memuat laporan dari server
async function loadReports() {
    loadingOverlay.classList.remove('d-none');

    try {
        const response = await fetch('api/get_reports.php');

        if (!response.ok) {
            throw new Error(`HTTP error ${response.status}`);
        }

        const type = response.headers.get('content-type');
        if (!type || !type.includes('application/json')) {
            throw new Error("Response is not JSON");
        }

        const data = await response.json();

        markersLayer.clearLayers();

        // jika tidak ada laporan
        if (!Array.isArray(data) || data.length === 0) {
            return;
        }

        data.forEach(r => {

            // memvalidasi koordinat
            const lat = Number(r.latitude);
            const lng = Number(r.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            const status = allowedStatus.includes(r.status) ? r.status : 'menunggu';

            const marker = L.marker([lat, lng], {
                icon: createCustomIcon(status)
            }).addTo(markersLayer);

            // sanitasi semua teks yang akan dipasang ke html
            const safeNama = sanitize(r.nama_lengkap);
            const safeJudul = sanitize(r.judul);
            const safeDesk  = sanitize(r.deskripsi);

            // tanggal
            const date = new Date(r.dibuat_pada);
            const formattedDate = date.toLocaleDateString('id-ID', {
                weekday: 'long', day: 'numeric', month: 'long',
                year: 'numeric', hour: '2-digit', minute: '2-digit'
            });

            // sanitasi nama file foto
            let fotoHtml = '';
            if (r.path_foto && /^[a-zA-Z0-9_\-\.]+$/.test(r.path_foto)) {
                fotoHtml = `
                    <p><strong>Foto:</strong></p>
                    <img src="uploads/laporan/${sanitize(r.path_foto)}" 
                         class="img-fluid rounded" style="max-height: 150px;">
                `;
            }

            const popupContent = `
                <div class="info-header">
                    Laporan Banjir #${String(r.id_laporan).padStart(6,'0')}
                </div>
                <div class="info-content">
                    <p><strong>Pelapor:</strong> ${safeNama}</p>
                    <p><strong>Tanggal:</strong> ${sanitize(formattedDate)}</p>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-${status}">
                            ${status.charAt(0).toUpperCase() + status.slice(1)}
                        </span>
                    </p>
                    <p><strong>Judul:</strong> ${safeJudul}</p>
                    <p><strong>Deskripsi:</strong> ${safeDesk}</p>
                    ${fotoHtml}
                </div>
            `;

            marker.bindPopup(popupContent, { maxWidth: 300 });

            // kontrol toggle filter
            const toggleElement = document.getElementById(
                `toggle${status.charAt(0).toUpperCase() + status.slice(1)}`
            );

            if (toggleElement && !toggleElement.checked) {
                const el = marker.getElement();
                if (el) el.style.display = 'none';
            }
        });

    } catch (err) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal memuat data',
            text: err.message
        });
    } finally {
        loadingOverlay.classList.add('d-none');
    }
}

// tombol toggle marker
function setupToggleControls() {
    document.querySelectorAll('.form-check-input').forEach(cb => {
        cb.addEventListener('change', function() {
            const status = this.id.replace('toggle', '').toLowerCase();
            markersLayer.eachLayer(layer => {
                if (layer.options.icon.options.className.includes(`status-${status}`)) {
                    const el = layer.getElement();
                    if (el) el.style.display = this.checked ? '' : 'none';
                }
            });
        });
    });
}

// tombol lokasi pengguna
function setupLocationButton() {
    document.getElementById('locateMe')?.addEventListener('click', () => {
        if (!navigator.geolocation) {
            Swal.fire({ icon: 'error', text: 'Browser tidak mendukung lokasi' });
            return;
        }

        navigator.geolocation.getCurrentPosition(
            pos => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;

                if (isNaN(lat) || isNaN(lng)) return;

                if (userLocationMarker) map.removeLayer(userLocationMarker);

                userLocationMarker = L.marker([lat, lng], {
                    icon: L.divIcon({
                        className: 'user-location-marker',
                        html: `<div style="background-color:#007bff; width:24px; height:24px; border-radius:50%; 
                                border:2px solid white; display:flex; align-items:center; justify-content:center;">
                                <i class="bi bi-person-fill" style="color:white; font-size:12px;"></i>
                               </div>`,
                        iconSize: [24,24],
                        iconAnchor: [12,12]
                    })
                }).addTo(map);

                userLocationMarker.bindPopup(
                    `Lokasi Anda<br>Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`
                ).openPopup();

                map.setView([lat, lng], 15);
            },
            err => Swal.fire({ icon: 'error', text: err.message }),
            { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
        );
    });
}

// overlay form login register
function setupAuthForms() {
    // tidak perlu diubah, aman karena tidak memasukkan data user ke html
}

// jalankan fungsi
document.addEventListener('DOMContentLoaded', () => {
    loadReports();
    setupToggleControls();
    setupLocationButton();
    setupAuthForms();
    setInterval(loadReports, 300000);
});

</script>