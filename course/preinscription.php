<?php
// 1. AFFICHAGE DES ERREURS
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$title = "Préinscription – Contrôle";
include 'header.php';

// 2. PARAMÈTRES DE CONNEXION (À remplir)
$host = 'localhost';
$dbname = 'NOM_DE_TA_BASE';
$username = 'TON_UTILISATEUR';
$password = 'TON_MOT_DE_PASSE';

$message_success = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $tel = htmlspecialchars($_POST['tel']);
        $ville = htmlspecialchars($_POST['ville']);
        $categorie = htmlspecialchars($_POST['categorie']);

        $sql = "INSERT INTO inscriptions (nom, prenom, email, tel, ville, categorie) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $tel, $ville, $categorie]);

        $message_success = "✅ Succès ! $prenom, vous êtes enregistré en base de données.";
    }
} catch (PDOException $e) {
    $message_success = "❌ Erreur : " . $e->getMessage();
}
?>

<style>
/* --- BASE & AMBIANCE ÉLÉGANTE (SANS NOIR NI BLANC CLASSIQUE) --- */
body {
    background: #0d1117 !important; /* Bleu pétrole / Minuit très profond */
    overflow-x: hidden;
    position: relative;
    color: #c9d1d9;
}

/* Remplacement des lasers par une lueur douce ambrée */
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: radial-gradient(circle at 50% -20%, rgba(212, 175, 55, 0.15), transparent);
    pointer-events: none;
    z-index: -1;
}

/* Remplacement des paillettes par un grain de papier texturé léger */
body::after {
    content: "";
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background-image: url('https://www.transparenttextures.com/patterns/stardust.png');
    opacity: 0.2;
    pointer-events: none;
    z-index: -1;
}

/* --- TITRES UNIS OR AMBRÉ (FINI LE MULTICOLORE) --- */
.page-title-section h1, h2 {
    background: none !important;
    color: #d4af37 !important; /* Or classique */
    text-transform: uppercase;
    font-weight: 900;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
    animation: none !important;
}

/* --- SECTION FORMULAIRE SOBRE --- */
.section {
    background: rgba(22, 27, 34, 0.8) !important; /* Gris-bleu foncé */
    backdrop-filter: blur(20px);
    padding: 50px;
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.3); /* Fine bordure dorée */
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    transform: translateY(-80px);
    margin-bottom: -40px;
}

/* --- CHAMPS DE SAISIE --- */
label {
    color: #d4af37 !important;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 1px;
}

input, select {
    background: rgba(13, 17, 23, 0.6) !important;
    border: 1px solid rgba(212, 175, 55, 0.2) !important;
    color: #fff !important;
    border-radius: 8px;
    padding: 12px;
}

input:focus, select:focus {
    border-color: #d4af37 !important;
    box-shadow: 0 0 10px rgba(212, 175, 55, 0.3) !important;
    outline: none;
}

/* --- BOUTON SOBRE ET PUISSANT --- */
.btn {
    background: #d4af37 !important; /* Fond Or */
    color: #0d1117 !important; /* Texte Bleu Minuit pour contraste */
    font-weight: 800 !important;
    text-transform: uppercase;
    letter-spacing: 2px;
    border: none;
    padding: 18px !important;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3) !important;
    transition: 0.3s;
    animation: none !important;
}

.btn:hover {
    background: #fff !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4) !important;
}

/* --- HEADER SECTION --- */
.page-title-section {
    background: linear-gradient(rgba(13, 17, 23, 0.7), rgba(13, 17, 23, 0.9)),
    url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=1440');
    background-size: cover;
    background-position: center;
    padding: 160px 20px;
}

/* --- ALERT SUCCESS --- */
.alert-success {
    background: rgba(46, 160, 67, 0.15);
    color: #3fb950;
    border: 1px solid #3fb950;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
}

.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

@media (max-width: 600px) {
    .grid-2 { grid-template-columns: 1fr; }
}

option { background: #0d1117; color: white; }
</style>

<div class="page-title-section">
<h1>Préinscription</h1>
<p style="opacity: 0.9; margin-top: 10px; font-weight: 800; font-size: 1.2rem; color: #d4af37; text-transform: uppercase; letter-spacing: 4px;">
Rejoignez l'élite de l'aventure
</p>
</div>

<div class="container">
<div class="section">
<?php if ($message_success): ?>
<div class="alert-success">
<?php echo $message_success; ?>
</div>
<?php endif; ?>

<h2 style="text-align: center; margin-bottom: 10px; font-size: 2rem;">Prêt pour le défi ?</h2>
<p class="intro" style="text-align:center; font-style:italic; color:#8b949e; margin-bottom:40px;">
Remplissez le formulaire pour valider votre accès.
</p>

<form action="preinscription.php" method="post">
<div class="grid-2">
<div class="form-group">
<label for="nom">Nom de famille</label>
<input type="text" id="nom" name="nom" placeholder="Votre nom" required>
</div>
<div class="form-group">
<label for="prenom">Prénom</label>
<input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required>
</div>
</div>

<div class="form-group" style="margin-bottom: 20px;">
<label for="email">Adresse Email</label>
<input type="email" id="email" name="email" placeholder="aventurier@email.com" required>
</div>

<div class="grid-2">
<div class="form-group">
<label for="tel">Téléphone</label>
<input type="tel" id="tel" name="tel" placeholder="06 -- -- -- --" required>
</div>
<div class="form-group">
<label for="ville">Ville</label>
<input type="text" id="ville" name="ville" placeholder="Ex: Lorgues" required>
</div>
</div>

<div class="form-group" style="margin-top: 20px; margin-bottom: 30px;">
<label for="categorie">Niveau de difficulté</label>
<select id="categorie" name="categorie" required>
<option value="">-- Sélectionnez votre circuit --</option>
<option value="debutant">🔵 Beginner (Circuit Bleu - 5km)</option>
<option value="intermediaire">🟣 Intermédiaire (Circuit Lilas - 12km)</option>
<option value="confirme">⚫ Expert (Circuit Noir - 25km)</option>
</select>
</div>

<button type="submit" class="btn">Valider mon inscription</button>
</form>
</div>
</div>

<?php include 'footer.php'; ?>
