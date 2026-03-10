<?php
// Paramètres de connexion (À modifier avec tes vrais codes)
$host = 'localhost';
$dbname = 'ton_nom_de_bdd';
$username = 'ton_utilisateur';
$password = '123456';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configuration pour afficher les erreurs si besoin
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
