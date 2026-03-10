<?php
$title = "Carte en direct – Contrôl";
include 'header.php';
?>

<style>
/* 1. PROTECTION DES TUILES */
.leaflet-container img.leaflet-tile {
    max-width: none !important;
    max-height: none !important;
    visibility: inherit !important;
}

/* 2. STYLE DE LA PAGE - REMPLACEMENT DU NOIR PAR UN BLEU ARDOISE PROFOND */
body {
    background: #1a202c !important; /* Bleu ardoise foncé */
    margin: 0;
    padding: 0;
}

#map {
height: 600px;
width: 100%;
border-radius: 20px;
border: 6px solid #e2e8f0; /* Gris perle très clair (pas blanc pur) */
background: #2d3748;
z-index: 10;
}

/* 3. PLEIN ÉCRAN FORCÉ */
.map-wrapper.fullscreen {
    position: fixed !important;
    top: 0 !important; left: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    z-index: 9999999 !important;
    background: #1a202c !important;
}

.map-wrapper.fullscreen #map {
    height: 100% !important;
    width: 100% !important;
    border: none !important;
    border-radius: 0 !important;
}

/* STYLE DE L'HORLOGE - REMPLACEMENT DU CYAN PAR UN OR AMBRÉ */
.live-clock {
    background: rgba(246, 173, 85, 0.1); /* Fond ambre léger */
    border: 1px solid #ed8936; /* Bordure orange/or */
    color: #f6ad55; /* Texte doré */
    padding: 10px 20px;
    border-radius: 10px;
    font-family: 'Courier New', Courier, monospace;
    font-weight: bold;
    text-align: center;
    margin-bottom: 15px;
    text-shadow: 0 0 8px rgba(237, 137, 54, 0.5);
}

/* Titre principal */
.page-title-section h1 {
    color: #e2e8f0 !important;
}

/* MASQUAGE RADICAL DE L'INTERFACE */
body.map-open > *:not(.container),
body.map-open header,
body.map-open footer,
body.map-open .page-title-section {
    display: none !important;
}

/* BOUTON FERMER - REMPLACEMENT DU MAGENTA PAR UN GRIS ANTHRACITE ET OR */
#closeMap {
display: none;
position: fixed;
top: 20px; right: 20px;
width: 50px; height: 50px;
z-index: 10000001 !important;
background: #2d3748;
color: #f6ad55;
border-radius: 50%;
cursor: pointer;
font-weight: bold;
border: 3px solid #f6ad55;
}
</style>

<div class="page-title-section">
<h1>Live Tracking <span class="live-badge" style="color:#f56565;">● EN LIGNE</span></h1>
</div>

<div class="container" style="margin-top: 30px;">
<div id="clock" class="live-clock">CHARGEMENT DU SIGNAL...</div>

<button id="closeMap">✕</button>
<div class="map-wrapper" id="mapWrapper" style="cursor: pointer;">
<div id="map"></div>
</div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// --- FONCTION HORLOGE TEMPS RÉEL ---
function updateClock() {
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateStr = now.toLocaleDateString('fr-FR', options);
    const timeStr = now.toLocaleTimeString('fr-FR');
    document.getElementById('clock').innerHTML = `📅 ${dateStr.toUpperCase()} | 🕒 ${timeStr}`;
}
setInterval(updateClock, 1000);
updateClock();

// Initialisation
var map = L.map('map', {
    zoomSnap: 1,
    trackResize: true
}).setView([43.4929, 6.3610], 14);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    noWrap: true,
    bounds: [[-90, -180], [90, 180]]
}).addTo(map);

// Marqueur de position - Changé en Orange/Or pour le thème
L.circleMarker([43.4929, 6.3610], { radius: 10, color: '#ed8936', fillColor: '#f6ad55', fillOpacity: 0.8 }).addTo(map);

const wrapper = document.getElementById('mapWrapper');
const closeBtn = document.getElementById('closeMap');

function repair() {
    window.dispatchEvent(new Event('resize'));
    setTimeout(function() {
        map.invalidateSize();
    }, 100);
    setTimeout(function() {
        map.invalidateSize();
    }, 500);
}

wrapper.addEventListener('click', function() {
    if(!this.classList.contains('fullscreen')) {
        this.classList.add('fullscreen');
        document.body.classList.add('map-open');
        closeBtn.style.display = 'block';
repair();
    }
});

closeBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    wrapper.classList.remove('fullscreen');
    document.body.classList.remove('map-open');
    closeBtn.style.display = 'none';
repair();
});

document.addEventListener('keydown', (e) => { if(e.key === "Escape") closeBtn.click(); });

window.onload = repair;
</script>

<?php include 'footer.php'; ?>
