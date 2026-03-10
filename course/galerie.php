<?php
$title = "Galerie – Contrôle";
include('header.php');
?>

<style>
/* --- AMBIANCE ÉLÉGANTE BLEU ARDOISE & OR --- */
body {
    background-color: #1a1d23 !important; /* Fond bleu ardoise très sombre */
    overflow-x: hidden;
    position: relative;
}

/* Suppression des balayages multicolores, remplacement par une lueur douce */
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: radial-gradient(circle at top right, rgba(212, 175, 55, 0.05), transparent);
    pointer-events: none;
    z-index: 1;
}

/* Scintillement discret */
body::after {
    content: "";
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background-image: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 80px 80px;
    pointer-events: none;
    z-index: 2;
}

/* --- TITRE OR FIXE --- */
.page-title-section {
    background: linear-gradient(rgba(26, 29, 35, 0.8), rgba(26, 29, 35, 0.95)),
    url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?q=80&w=1200');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    padding: 120px 20px;
    border-bottom: 3px solid #d4af37; /* Bordure Or */
}

.page-title-section h1 {
    font-size: 4rem;
    text-transform: uppercase;
    color: #d4af37 !important; /* Couleur Or fixe */
    font-weight: 900;
    text-align: center;
    filter: drop-shadow(0 2px 10px rgba(0, 0, 0, 0.5));
    animation: fadeInUp 1s ease;
}

/* --- GRILLE ET CARTES "PRESTIGE" --- */
.gallery-container {
    max-width: 1200px;
    margin: -60px auto 80px;
    padding: 0 20px;
    position: relative;
    z-index: 10;
}

.photo-card {
    position: relative;
    height: 400px;
    border-radius: 20px;
    overflow: hidden;
    background: #111;
    border: 2px solid #d4af37; /* Bordure Or fixe */
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    transition: all 0.4s ease;
    animation: fadeInUp 0.8s ease backwards;
}

.photo-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(212, 175, 55, 0.2) !important;
    border-color: #fff;
}

.photo-info {
    background: linear-gradient(transparent, rgba(26, 29, 35, 0.95));
    color: #fff;
    padding: 20px;
}

.photo-info h3 {
    color: #d4af37 !important; /* Rappel de l'Or */
    margin: 0;
    font-size: 1.5rem;
}

.photo-info p {
    color: #cbd5e0;
    margin-top: 5px;
}

/* Animation d'entrée */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="page-title-section">
<h1>L'Aventure en Images</h1>
<p style="font-weight: 800; color: #d4af37; text-align: center; letter-spacing: 3px; text-transform: uppercase;">
ÉDITION COURSE D'ORIENTATION 2026
</p>
</div>

<div class="gallery-container">
<div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
<?php
$photos = [
    ["La Forêt des Ombres", "Exploration matinale", "https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800"],
["Lecture de Carte", "Analyse d'itinéraire précis", "https://images.unsplash.com/photo-1516738901171-8eb4fc13bd20?w=800"],
["L'Effort Intense", "Course trail hors-piste", "https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?w=800"],
["Le Sommet", "Vue sur l'objectif final", "https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800"],
["Esprit d'Équipe", "Briefing avant départ", "https://images.unsplash.com/photo-1551632811-561732d1e306?w=800"]
];

$delay = 0;
foreach ($photos as $p) {
    echo '
    <div class="photo-card" style="animation-delay: '.$delay.'s">
    <img src="'.$p[2].'" alt="'.$p[0].'" style="width:100%; height:100%; object-fit:cover;">
    <div class="photo-info" style="position:absolute; bottom:0; left:0; right:0;">
    <h3>'.$p[0].'</h3>
    <p>'.$p[1].'</p>
    </div>
    </div>';
    $delay += 0.1;
}
?>
</div>
</div>

<?php include('footer.php'); ?>
