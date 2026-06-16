<?php
// Activation ou reprise du cycle de vie de la session globale sur le serveur
session_start();

// Définition des constantes de connexion locales à l'environnement XAMPP
$db_host = 'localhost';       // Adresse locale de la base de données
$db_name = 'carnet_notes_db'; // Nom de la base de données cible
$db_user = 'root';            // Identifiant par défaut sous XAMPP
$db_pass = '';                // Mot de passe vide par défaut sous XAMPP

try {
    // Instanciation de l'objet de connexion PDO avec forçage de l'encodage UTF8 complet
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    
    // Configuration de PDO pour intercepter et lever des exceptions explicites en cas d'erreur SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Assignation du mode de retour par défaut sous forme de tableaux associatifs (clé => valeur)
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Interception immédiate d'une panne de connexion et arrêt propre avec message d'erreur
    die("Échec critique de connexion à la base de données : " . $e->getMessage());
}
?>