<?php
require_once 'config.php';

try {
    // On vide la table pour repartir sur de bonnes bases
    $pdo->exec("TRUNCATE TABLE users");
    
    // On génère le hash parfait directement depuis votre moteur PHP local
    $username = 'admin';
    $password_clair = 'admin123';
    $password_hashed = password_hash($password_clair, PASSWORD_BCRYPT);
    
    // Insertion en base de données
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:user, :pass)");
    $stmt->execute([
        ':user' => $username,
        ':pass' => $password_hashed
    ]);
    
    echo "Compte administrateur créé avec succès !<br>";
    echo "Identifiant : <b>admin</b><br>";
    echo "Mot de passe : <b>admin123</b><br><br>";
    echo "<a href='login.php'>Aller à la page de connexion</a>";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>