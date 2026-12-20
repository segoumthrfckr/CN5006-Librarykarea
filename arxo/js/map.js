if (typeof L !== 'undefined') {
    const position = [37.945008,23.774061];
    const map = L.map('map').setView(position, 15);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    L.marker(position).addTo(map).bindPopup('H δημοτική Βιβλιοθήκη του Καρέα');
} else {
    document.querySelector('#map-status').textContent = 'Ο χάρτης απαιτεί σύνδεση στο διαδίκτυο.';
}
