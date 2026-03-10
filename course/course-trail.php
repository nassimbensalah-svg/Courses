<?php
$pageTitle = "Course Trail – Contrôle"; // Titre de l'onglet spécifique
include('header.php');
?>

<style>
/* --- AMBIANCE ARDOISE & CYAN --- */
body {
    background: #1a202c !important; /* Gris ardoise profond (pas noir, pas blanc) */
    position: relative;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    overflow-x: hidden;
}

/* Texture de fond subtile (points de grille) */
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background-image: radial-gradient(rgba(0, 255, 255, 0.05) 1px, transparent 1px);
    background-size: 30px 30px;
    z-index: -1;
}

/* --- TITRES UNIS CYAN --- */
h2, h3, h4 {
    background: none;
    -webkit-background-clip: initial;
    background-clip: initial;
    color: #00ffff !important; /* Couleur de base : Cyan */
    text-transform: uppercase;
    letter-spacing: 2px;
    filter: drop-shadow(0 0 5px rgba(0, 255, 255, 0.3));
    animation: none; /* Suppression de l'animation arc-en-ciel */
}

/* --- CONTENEUR ET BLOCS --- */
.container {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(15px);
    border-radius: 30px;
    padding: 40px;
    border: 1px solid rgba(0, 255, 255, 0.1);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
}

.main-title p {
    color: #a0aec0 !important; /* Gris bleuté doux */
    font-size: 1.1rem;
}

/* Boîte de contenu avec bordure Cyan fixe */
div[style*="background: #f9f9f9"] {
    background: rgba(0, 0, 0, 0.2) !important;
    border: 1px solid #00ffff !important;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.1) !important;
    animation: none !important;
}

/* --- TEXTES & ACCENTS --- */
strong {
    color: #00ffff !important;
    text-shadow: 0 0 2px rgba(0, 255, 255, 0.5);
}

p {
    color: #cbd5e0 !important;
    line-height: 1.8;
}

/* --- HERO BANNER --- */
.hero-banner {
    border-bottom: 4px solid #00ffff;
    height: 60vh;
    animation: none !important;
}

/* --- ÉTAPES ET BOUTONS --- */
.step-item {
    background: rgba(255, 255, 255, 0.05) !important;
    border-left: 5px solid #00ffff !important;
    transition: all 0.3s ease;
}

.step-item:hover {
    transform: translateX(10px);
    background: rgba(0, 255, 255, 0.05) !important;
}

.cta-box {
    background: #2d3748 !important; /* Bleu nuit un peu plus clair */
    border: 2px solid #00ffff !important;
    animation: none !important;
}

.btn {
    background: #00ffff !important;
    color: #1a202c !important; /* Texte sombre sur bouton lumineux */
    font-weight: bold;
    border-radius: 8px;
    box-shadow: 0 4px 14px 0 rgba(0, 255, 255, 0.39);
    transition: 0.3s;
    text-transform: uppercase;
}

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0, 255, 255, 0.5);
    background: #ffffff !important;
}
</style>

<div class="hero-banner" style="background-image: linear-gradient(rgba(26, 32, 44, 0.7), rgba(26, 32, 44, 0.7)), url('https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?w=1200');">
<h2 style="color: white !important;">Le physique rencontre le mental.<br>Courez hors-piste.</h2>
</div>

<div class="container">
<div class="main-title">
<h2>Course Trail & Endurance</h2>

<p style="margin-top: 25px; font-style: italic;">
Le trail en orientation ne se limite pas à courir. C'est un effort brut où chaque foulée doit être calculée en fonction du relief et de votre capacité à rester lucide malgré l'épuisement.
</p>
</div>

<div style="margin-bottom: 50px; text-align: left; line-height: 1.6; background: #f9f9f9; padding: 30px; border-radius: 8px;">
<h3 style="display: inline-block; padding-bottom: 5px; text-transform: uppercase;">🚩 Guide Complet : La Course Trail</h3>

<div style="margin-top: 20px;">
<strong>A. L'Armure et l'Équipement Spécifique</strong><br>
Le choix de votre équipement est votre première décision stratégique. En orientation, on ne court pas sur des sentiers balisés : on s'immerge dans une nature sauvage et imprévisible.
</div>

<div style="margin-top: 20px;">
<strong>B. La Bio-Mécanique en Relief</strong><br>
L'art du trail réside dans la "foulée adaptative". Vous devez apprendre à basculer instantanément entre la course fluide et la marche active.
</div>

<div style="margin-top: 20px;">
<strong>C. La Lecture de Carte à Haute Intensité</strong><br>
C’est le cœur du métier qui sépare le coureur de l'orienteur. Savoir interpréter des courbes de niveau complexes alors que votre rythme cardiaque dépasse les 160 battements par minute est un défi extrême.
</div>

<div style="margin-top: 20px;">
<strong>D. La Dialectique de l'Itinéraire</strong><br>
La ligne droite est le chemin le plus court, mais c'est rarement le plus rapide. Le traileur expert développe un instinct pour la "pénétrabilité" du terrain.
</div>

<div style="margin-top: 20px;">
<strong>Z. La Zone de Finisseur et le Sprint Final</strong><br>
L'approche de la ligne d'arrivée est une barrière psychologique redoutable. Le sprint final n'est pas qu'une question de jambes, c'est l'ultime validation de votre préparation mentale.
</div>
</div>

<div style="width: 100%; margin: 20px 0;">
<img src="https://cdn-s-www.leprogres.fr/images/0CB5A726-C098-4760-96AC-A95A10B502FF/NW_raw/un-millier-d-equipe-est-attendu-au-depart-de-ce-raid-d-orientation-de-deux-jours-photo-guy-domain-1454094147.jpg"
style="width: 100%; height: auto; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); display: block;">
</div>

<div class="step-section">
<h3 style="text-align: center; margin-bottom: 50px; text-transform: uppercase;">Conseils de Traileur</h3>

<div class="step-item" style="padding: 20px; margin-bottom: 15px; border-radius: 10px;">
<h4>Économie de course</h4>
<p>Sur 72 heures, la gestion de l'allure est capitale. Ne sprintez pas dans les montées si vous ne pouvez pas relancer immédiatement au sommet.</p>
</div>

<div class="step-item" style="padding: 20px; margin-bottom: 15px; border-radius: 10px;">
<h4>Équipement</h4>
<p>Privilégiez des chaussures avec une forte accroche (crampons) pour ne pas glisser lors des azimuts brutaux en devers.</p>
</div>

<div class="step-item" style="padding: 20px; margin-bottom: 15px; border-radius: 10px;">
<h4>Hydratation & Mental</h4>
<p>Une mauvaise hydratation mène à l'erreur de lecture. Buvez régulièrement pour garder votre cerveau oxygéné et alerte.</p>
</div>
</div>

<div class="cta-box" style="padding: 50px; text-align: center; border-radius: 20px; margin-top: 40px;">
<h2 style="color: white !important;">VOS JAMBES SONT-ELLES PRÊTES ?</h2>
<a href="index.php" class="btn" style="padding: 15px 30px; text-decoration: none; display: inline-block; margin-top: 20px;">Retour à l'accueil</a>
</div>
</div>

<?php include('footer.php'); ?>
