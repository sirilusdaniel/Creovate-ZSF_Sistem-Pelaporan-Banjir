// Initialize map
function initMap() {
    // Default center (Jakarta)
    const defaultCenter = [-6.2088, 106.8456];
    const map = L.map('map').setView(defaultCenter, 13);

    // Tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    let marker = null;
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const coordsDisplay = document.getElementById('coordinates');
    const submitBtn = document.getElementById('submitBtn');

    // Handle map click
    map.on('click', function(e) {
        if (marker) {
            map.removeLayer(marker);
        }
        
        marker = L.marker(e.latlng, {
            draggable: true
        }).addTo(map)
        .bindPopup(`Lokasi terpilih:<br>Lat: ${e.latlng.lat.toFixed(6)}<br>Lng: ${e.latlng.lng.toFixed(6)}`)
        .openPopup();

        updateCoordinates(e.latlng.lat, e.latlng.lng);
        
        // Enable form submission
        submitBtn.disabled = false;
    });

    // Handle marker drag
    map.on('popupopen', function() {
        marker.on('dragend', function(e) {
            const newPos = marker.getLatLng();
            marker.setPopupContent(`Lokasi terpilih:<br>Lat: ${newPos.lat.toFixed(6)}<br>Lng: ${newPos.lng.toFixed(6)}`);
            updateCoordinates(newPos.lat, newPos.lng);
        });
    });

    // Current location button
    document.getElementById('currentLocationBtn').addEventListener('click', function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;
                
                if (marker) {
                    map.removeLayer(marker);
                }
                
                map.setView([userLat, userLng], 15);
                marker = L.marker([userLat, userLng], {
                    draggable: true
                }).addTo(map)
                .bindPopup(`Lokasi Anda:<br>Lat: ${userLat.toFixed(6)}<br>Lng: ${userLng.toFixed(6)}`)
                .openPopup();

                updateCoordinates(userLat, userLng);
                submitBtn.disabled = false;
            }, function(error) {
                alert('Gagal mendapatkan lokasi: ' + error.message);
            });
        } else {
            alert('Browser Anda tidak mendukung geolokasi.');
        }
    });

    // Reset map button
    document.getElementById('resetMapBtn').addEventListener('click', function() {
        map.setView(defaultCenter, 13);
        if (marker) {
            map.removeLayer(marker);
            marker = null;
        }
        latInput.value = '';
        lngInput.value = '';
        coordsDisplay.textContent = 'Klik pada peta untuk memilih lokasi';
        submitBtn.disabled = true;
    });

    // Update coordinate display
    function updateCoordinates(lat, lng) {
        latInput.value = lat;
        lngInput.value = lng;
        coordsDisplay.textContent = `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
    }
}

// Initialize map when page loads
document.addEventListener('DOMContentLoaded', initMap);