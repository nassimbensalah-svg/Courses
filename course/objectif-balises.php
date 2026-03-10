<?php
$pageTitle = "Objectif : Balises – Contrôle"; // Titre de l'onglet spécifique
include('header.php');
?>

<style>
/* --- NOUVELLE AMBIANCE : TERRAIN & AVENTURE --- */
body {
    /* Fond dégradé sombre avec une image de texture subtile (effet carte/nature) */
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
    background-attachment: fixed !important;
    position: relative;
    刻 overflow-x: hidden;
}

/* Ajout d'une texture de carte topographique subtile sur tout le fond */
body::after {
    content: "";
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png'); /* Texture légère */
    opacity: 0.1;
    pointer-events: none;
    z-index: 0;
}

/* Lueur douce retravaillée pour simuler une boussole ou un lever de soleil */
body::before {
    content: "";
    position: fixed;
    top: -10%; right: -10%; width: 50%; height: 50%;
    background: radial-gradient(circle, rgba(243, 229, 171, 0.05) 0%, transparent 70%);
    pointer-events: none;
    z-index: 1;
}

/* --- TITRES UNIS OR SABLE --- */
h1, h2, h3, h4 {
    text-transform: uppercase;
    font-weight: 800 !important;
    letter-spacing: 2px;
    background: none !important;
    -webkit-background-clip: initial !important;
    background-clip: initial !important;
    color: #f3e5ab !important;
    animation: none !important;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3)) !important;
}

/* --- CARTES ET SECTIONS --- */
.container {
    background: rgba(15, 23, 42, 0.85); /* Un peu plus opaque pour la lisibilité */
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 40px;
    border: 1px solid rgba(243, 229, 171, 0.15);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    margin-top: -50px;
    position: relative;
    z-index: 2;
}

.step-item {
    background: rgba(255, 255, 255, 0.02) !important;
    border: 1px solid rgba(243, 225, 171, 0.4);
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 20px;
    transition: all 0.3s;
}

.step-item:hover {
    background: rgba(243, 229, 171, 0.05) !important;
    border-color: #f3e5ab;
    transform: translateY(-5px);
}

/* --- TEXTES --- */
p, div {
    color: #cbd5e1 !important; /* Gris clair équilibré */
}

strong {
    color: #f3e5ab !important;
    text-shadow: none !important;
}

/* --- HERO & CTA BOX --- */
.hero-banner {
    height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 4px solid #f3e5ab;
    background-position: center;
    background-size: cover;
}

.cta-box {
    background: linear-gradient(to bottom, rgba(243, 229, 171, 0.02), rgba(243, 229, 171, 0.08)) !important;
    border: 1px solid #f3e5ab !important;
    padding: 60px;
    border-radius: 20px;
}

.btn {
    background: #f3e5ab !important;
    color: #0f172a !important;
    font-weight: bold;
    border: none;
    padding: 15px 40px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    transition: 0.3s;
}

.btn:hover {
    background: #ffffff !important;
    transform: scale(1.05);
}

img {
    border: 1px solid rgba(243, 229, 171, 0.2);
}
</style>

<div class="hero-banner" style="background-image: linear-gradient(rgba(15, 23, 42, 0.5), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1200');">
<h2>La quête des balises<br>est lancée.</h2>
</div>

<div class="container">

<div style="display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 30px;">
<img src="https://shutterstock.com/2656566177" alt="Logo" style="width: 60px; height: 60px; border: none; filter: none;">
<h1 style="margin: 0; font-size: 2.5rem; color: #f3e5ab !important;">CONTRÔLE</h1>
</div>

<div class="main-title">
<h2 style="text-align: center;">Objectif : Balises</h2>
<div style="margin-top: 25px; text-align: left; line-height: 1.6;">
<p style="font-style: italic; text-align: center; margin-bottom: 30px; color: #f3e5ab !important;">
"Trouver une balise ne relève pas de la chance, mais d'une lecture rigoureuse du terrain."
</p>

<h3 style="display: inline-block; padding-bottom: 5px;">🚩 Guide Complet</h3>

<div style="margin-top: 20px;">
<strong>A. La Phase de Réflexion</strong><br>
Analyse de la Carte : Décryptez la symbologie technique.<br>
Tracé de l'Itinéraire : Visualisez votre chemin avec clarté.
</div>

<div style="margin-top: 20px;">
<strong>B. La Navigation de Précision</strong><br>
Utilisation des Points d'Appui : Visez votre cible avec une rigueur absolue.<br>
Tenue de Cap : Gardez l'azimut, même au cœur de l'effort.
</div>

<div style="margin-top: 20px; margin-bottom: 40px;">
<strong>C. La Validation Électronique</strong><br>
Le Pointage SportIdent : Le signal sonore valide votre réussite.
</div>
</div>
</div>

<div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; margin: 40px 0;">
<div style="flex: 1; min-width: 300px; max-width: 500px;">
<img src="https://www.ffcorientation.fr/media/cms_page_media/92/CC1.jpg" alt="Circuits 1" style="width: 100%; height: auto; border-radius: 8px;">
</div>
</div>

<div class="step-section">
<h3 style="text-align: center; margin-bottom: 50px;">Conseils Techniques</h3>
<div class="step-item">
<h4>L'Attaque de la Balise</h4>
<p>Choisissez un point d'appui proche avant de vous lancer vers le poste final.</p>
</div>
<div class="step-item">
<h4>La validation</h4>
<p>Sans le signal sonore, votre passage n'est pas enregistré par le système SportIdent.</p>
</div>
</div>

<div class="cta-box" style="text-align: center;">
<h2>PRÊT POUR LA CHASSE ?</h2>
<a href="index.php" class="btn">Retour à l'accueil</a>
</div>
</div>

<?php include('footer.php'); ?>
