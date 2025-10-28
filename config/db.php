<?php
$host = "votre_host.com...";  // Ton hostname exact
$dbname = "votre_base";  // Ton nom de base
$username = "votre_user";        // Ton username
$password = "votre_mdp";     // Ton mot de passe

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}
?>
