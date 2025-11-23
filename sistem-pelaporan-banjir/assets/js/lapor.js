let map;
let marker;
let confirmedLocation = false;

document.addEventListener('DOMContentLoaded', function() {
    const defaultLat = -6.2088;
    const defaultLng = 106.8456;
    
    map = L.map('map').setView([defaultLat, defaultLng], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    
    document.getElementById('reportFormContainer').style.display = 'none';
    
    map.on('click', function(e) {
        if (!confirmedLocation) {
            updateMarker(e.latlng);
            updateCoordinates(e.latlng.lat, e.latlng.lng);
            document.getElementById('confirmLocationBtn').disabled = false;
        }
    });
    
    document.getElementById('getLocationBtn').addEventListener('click', function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const userLatLng = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    updateMarker(userLatLng);
                    updateCoordinates(userLatLng.lat, userLatLng.lng);
                    map.setView(userLatLng, 16);
                    document.getElementById('confirmLocationBtn').disabled = false;
                },
                function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Mendapatkan Lokasi',
                        text: 'Tidak dapat mendapatkan lokasi Anda. Pastikan izin lokasi telah diberikan.',
                    });
                }
            );
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Browser Tidak Mendukung',
                text: 'Browser Anda tidak mendukung geolokasi.',
            });
        }
    });
    
    document.getElementById('confirmLocationBtn').addEventListener('click', function() {
        confirmedLocation = true;
        document.getElementById('reportFormContainer').style.display = 'block';
        this.disabled = true;
        document.getElementById('getLocationBtn').disabled = true;
        
        document.getElementById('reportFormContainer').scrollIntoView({ behavior: 'smooth' });
        
        Swal.fire({
            icon: 'success',
            title: 'Lokasi Dikonfirmasi',
            text: 'Silahkan lengkapi formulir laporan Anda.',
            timer: 2000,
            showConfirmButton: false
        });
    });
});

function updateMarker(latlng) {
    if (marker) {
        map.removeLayer(marker);
    }
    marker = L.marker(latlng).addTo(map);
}

function updateCoordinates(lat, lng) {
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;
}
