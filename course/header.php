<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title><?php echo isset($title) ? $title : "Contrôle – Course d’Orientation"; ?></title>
<style>
/* --- Gardez tout votre CSS ici --- */
* { box-sizing: border-box; transition: all 0.3s ease; }

body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    /* Fond très clair pour faire ressortir le lagon */
    background-color: #f0fdfa;
    color: #002b36;
    line-height: 1.6;
}

header {
    /* Application de la couleur #993300 */
    background-color: #993300;
    color: #993333;
    padding: 50px 20px;
    text-align: center;
    border-bottom: 5px solid #4db6ac;
}

.logo-container { display: flex; flex-direction: column; align-items: center; gap: 10px; }

.logo {
    width: 120px;
    height: auto;
    margin-bottom: 5px;
    /* Ajustement du filtre pour une visibilité douce sur le turquoise */
    filter: brightness(0.9) contrast(1.1);
}

.balise-icon {
    display: inline-block;
    width: 30px;
    height: 30px;
    /* Dégradé blanc et turquoise sombre */
    background: linear-gradient(135deg, #ffffff 50%, #00897b 50%);
    margin-right: 15px;
    border: 2px solid #993333;
    transform: rotate(-10deg);
    vertical-align: middle;
    box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
}

header h1 {
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 6px;
    font-size: 3em;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #004d40;
}

header p {
    margin-top: 5px;
    opacity: 0.9;
    font-weight: 600;
    letter-spacing: 2px;
}

nav {
    /* Navigation un peu plus profonde que le header */
    background-color: #80cbc4;
    display: flex;
    justify-content: center;
    padding: 5px 0;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

nav a {
    color: #993333;
    padding: 15px 25px;
    text-decoration: none;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 0.85em;
}

nav a:hover {
    color: #ffffff;
    background-color: #00897b;
}

.hero-banner {
    width: 100%;
    height: 60vh;
    /* Superposition turquoise translucide */
    background: linear-gradient(rgba(0, 77, 64, 0.4), rgba(0, 77, 64, 0.4)), url('https://thumbs.dreamstime.com/b/boussole-sur-la-carte-touristique-pour-l-orientation-le-terrain-alculateur-de-d%C3%A9clinaison-magn%C3%A9tique-aide-explorateur-historique-211278252.jpg');
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-align: center;
}

.hero-banner h2 {
    font-size: 3.5em;
    text-transform: uppercase;
    border-left: 10px solid #993333;
    padding-left: 30px;
    text-shadow: 3px 3px 15px rgba(0,0,0,0.5);
}

.container { padding: 80px 20px; max-width: 1200px; margin: auto; }

.main-title h2 {
    font-size: 2.5em;
    color: #993333;
    text-transform: uppercase;
    position: relative;
    display: inline-block;
}

.main-title h2::after {
    content: "";
    width: 80px;
    height: 4px;
    background: #4db6ac;
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
}

.feature-card {
    background: white;
    border-top: 5px solid #993333;
    box-shadow: 0 10px 30px rgba(0,77,64,0.05);
}

.feature-card h3 { color: #993333; }

.step-section {
    /* Section des étapes en fond Lagon */
    background-color: #993333;
    color: #993333;
    padding: 60px;
    border-radius: 10px;
    margin-bottom: 80px;
}

.step-item { border-left: 2px solid #993333; }
.step-item::before { background: #00897b; }
.step-item h4 { color: #00796b; }

.cta-box {
    background: linear-gradient(rgba(0, 77, 64, 0.7), rgba(0, 77, 64, 0.7)), url('https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1200&q=80');
    background-size: cover;
}

.btn {
    background-color: #00897b;
    color: white;
}

.btn:hover {
    background-color: #993333;
    color: #004d40;
}

footer {
    background-color: #002b36;
    color: #80cbc4;
    text-align: center;
    padding: 40px;
}

/* --- AJOUT MULTICOLORE ANIMÉ (Chirurgical) --- */
header h1 {
    background: linear-gradient(to right, #ff2400, #e81d1d, #e8b71d, #1de840, #1ddde8, #2b1de8, #dd1de8, #ff2400);
    background-size: 200% auto;
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent !important;
    animation: rainbow_move 3s linear infinite;
}

.balise-icon {
    background: linear-gradient(45deg, #ff2400, #1de840, #1ddde8, #dd1de8) !important;
    border: 2px solid white !important;
}

@keyframes rainbow_move {
    to { background-position: 200% center; }
}
</style>
</head>
<body>

<header>
<div class="logo-container">
<img src="https://www.shutterstock.com/image-illustration/compass-illustration-mountains-sea-waves-260nw-2656566177.jpg" alt="Logo Contrôle" class="logo">
<div class="brand-wrapper">
<h1><span class="balise-icon"></span>Contrôle</h1>
<p>ORIENTATION • STRATÉGIE • AVENTURE</p>
</div>
</div>
</header>

<nav>
<a href="index.php">Accueil</a>
<a href="carte.php">Carte en direct</a>
<a href="galerie.php">Galerie</a>
<a href="preinscription.php">S'inscrire</a>
</nav>
