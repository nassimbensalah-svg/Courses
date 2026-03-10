<?php
$pageTitle = "Accueil – Contrôle";
include('header.php');
?>

<style>
/* --- AMBIANCE SOBRE ET MODERNE --- */
body {
    background: #1a1a2e !important; /* Bleu nuit profond au lieu du noir */
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    scroll-behavior: smooth;
    overflow-x: hidden;
    position: relative;
}

/* Fond uni élégant avec une légère variation */
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: #1a1a2e; /* Couleur de base unie */
    z-index: -3;
}

/* Texture de points discrète */
body::after {
    content: "";
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background-image: radial-gradient(circle, #4ecca3 1px, transparent 1px);
    background-size: 50px 50px;
    opacity: 0.05;
    z-index: -1;
    pointer-events: none;
}

/* --- TITRES EN BLANC --- */
h2, h3, h4 {
    text-transform: uppercase;
    color: #ffffff !important; /* Modification demandée : titres en blanc */
    letter-spacing: 3px;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.5));
}

/* --- BANNIÈRE HERO --- */
.hero-banner {
    background: linear-gradient(rgba(26, 26, 46, 0.6), rgba(26, 26, 46, 0.8)),
    url('https://images.unsplash.com/photo-1551632811-561732d1e306?q=80&w=1200');
    background-attachment: fixed;
    background-position: center 30%;
    background-size: cover;
    height: 85vh;
    border-bottom: 5px solid #4ecca3;
    box-shadow: 0 0 30px rgba(78, 204, 163, 0.2);
}

.hero-banner h2 {
    font-size: 4.5rem;
    border-left: 15px solid #4ecca3 !important;
    padding-left: 35px;
    color: #ffffff !important;
    text-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
}

/* --- CARTES VERSION "GLASS" --- */
.feature-card, .step-item {
    background: rgba(255, 255, 255, 0.03) !important;
    backdrop-filter: blur(15px);
    border: 1px solid rgba(78, 204, 163, 0.2) !important;
    color: white !important;
    transition: all 0.4s ease;
}

.feature-card:hover, .step-item:hover {
    transform: translateY(-10px);
    border-color: #4ecca3 !important;
    background: rgba(78, 204, 163, 0.05) !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important;
}

p {
    color: #d1d1e9 !important;
}

/* --- BOUTON SOBRE --- */
.btn {
    background: #4ecca3 !important;
    color: #1a1a2e !important;
    font-weight: bold;
    border: none;
    padding: 15px 30px;
    border-radius: 5px;
    transition: transform 0.2s;
}

.btn:hover {
    transform: scale(1.05);
    background: #45b791 !important;
}

/* --- CTA BOX --- */
.cta-box {
    background: #232946 !important;
    border: 2px solid #4ecca3 !important;
    padding: 50px;
    text-align: center;
    border-radius: 20px;
}

/* Ajustement des images */
.feature-card img {
    filter: grayscale(20%) contrast(1.1);
}
</style>

<div class="hero-banner">
<div class="hero-banner-content">
<h2>Dépassez vos limites<br>en pleine nature.</h2>
</div>
</div>

<div class="container">
<div class="main-title" style="text-align: center; margin-bottom: 80px; margin-top: 50px;">
<h2>Présentation de l'Épreuve</h2>
<div style="max-width: 800px; margin: 25px auto;">
<h3>Le Compte à Rebours est Lancé</h3>
<p>Plongez dans une immersion totale au cœur de la nature sauvage pour une épopée de trois heures consécutives. Ici, chaque minute est un capital et chaque seconde d'hésitation est une erreur de trop.</p>

<br>
<h3>180 Minutes de Lucidité sous Pression</h3>
<p>Oubliez la balade : c’est une bataille contre le chronomètre. Dans cette course d'orientation flash, votre cerveau doit fonctionner aussi vite que vos jambes.</p>

<br>
<h3>La Stratégie du Chrono</h3>
<p>C’est un condensé d’adrénaline pure où la satisfaction ne vient pas de la distance parcourue, mais de la propreté de votre trace.</p>
</div>
</div>

<div class="features-grid">
<?php
$features = [
    ["Navigation Pure", "Décodez les courbes de niveau. Seule votre analyse compte.", "https://images.unsplash.com/photo-1516738901171-8eb4fc13bd20?w=800", "carte.php"],
["Objectif : Balises", "Trouvez les postes de contrôle dissimulés dans le relief.", "https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800", "objectif-balises.php"],
["Course Trail", "Le physique rencontre le mental. Courez hors-piste.", "https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?w=800", "course-trail.php"    ]
];

foreach ($features as $f) {
    $onClick = ($f[3] !== "#") ? 'onclick="window.location.href=\'' . $f[3] . '\';"' : '';
    echo '<div class="feature-card" ' . $onClick . ' style="cursor: pointer; border-radius: 20px; overflow: hidden; margin-bottom: 20px;">
    <img src="' . $f[2] . '" alt="' . $f[0] . '" style="height:260px; width:100%; object-fit:cover;">
    <div class="feature-card-content" style="padding:30px;">
    <h3>' . $f[0] . '</h3>
    <p style="font-size: 15px;">' . $f[1] . '</p>
    </div>
    </div>';
}
?>
</div>

<div class="step-section">
<h2 style="text-align: center; margin: 80px 0 50px;">Le Parcours du Compétiteur</h2>
<div class="step-item" style="padding: 20px; margin-bottom: 15px; border-radius: 10px;">
<h4>01. Check-in & Puce SportIdent</h4>
<p>Réception de votre doigt électronique SportIdent.</p>
</div>
<div class="step-item" style="padding: 20px; margin-bottom: 15px; border-radius: 10px;">
<h4>02. LE SAS DE DÉPART</h4>
<p>Moment de tension : vous récupérez votre carte.</p>
</div>
<div class="step-item" style="padding: 20px; margin-bottom: 15px; border-radius: 10px;">
<h4>03. LE POINTAGE ÉLECTRONIQUE</h4>
<p>Un signal sonore valide votre réussite stratégique.</p>
</div>
</div>

<div class="cta-box" style="margin: 80px 0;">
<h2 style="font-size: 2.5rem; color: white !important;">PRÊT À TROUVER VOTRE CHEMIN ?</h2>
<p style="color: #d1d1e9 !important; margin-bottom: 40px; font-size: 18px;">Rejoignez l'aventure dès maintenant.</p>
<a href="preinscription.php" class="btn">S'inscrire à la course</a>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const observerOptions = { threshold: 0.15 };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    const itemsToAnimate = document.querySelectorAll('.feature-card, .step-item, .cta-box, .main-title');
    itemsToAnimate.forEach(el => {
        el.style.opacity = '0';
    el.style.transition = 'all 0.6s ease-out';
    observer.observe(el);
    });
});
</script>

<?php include('footer.php'); ?>
