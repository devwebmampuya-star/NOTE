<?php
// ==========================================================================
// CONFIGURATION ET PROTECTION DE LA SESSIONS
// ==========================================================================
require_once 'config.php';

// Si l'utilisateur est déjà connecté, on l'envoie directement sur le tableau de bord
if (isset($_SESSION['user_admin'])) {
    header('Location: index.php');
    exit;
}

$error_message = ''; // Contiendra le message en cas d'erreur de saisie

// ==========================================================================
// TRAITEMENT DU FORMULAIRE DE CONNEXION (POST)
// ==========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage des entrées utilisateurs (retire les espaces inutiles)
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Préparation de la requête SQL sécurisée pour chercher l'admin
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        // Si l'utilisateur existe et que le mot de passe est validé par BCRYPT
        if ($user && password_verify($password, $user['password'])) {
            // Création des variables de session de connexion
            $_SESSION['user_admin'] = $user['username'];
            $_SESSION['user_id'] = $user['id_user'];
            
            // Redirection vers l'application
            header('Location: index.php');
            exit;
        } else {
            $error_message = "Identifiants invalides ou incorrects.";
        }
    } else {
        $error_message = "Veuillez remplir l'ensemble des champs requis.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Espace Privé</title>
    <!-- Importation de la police Google Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- LIEN VERS LE FICHIER DE STYLE SÉPARÉ -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body"> <!-- Utilisation de la classe de centrage spécifique au login -->

    <div class="login-card">
        <h2>Note</h2>
        <div class="subtitle">Accéder à votre carnet de notes privé</div>
        
        <!-- Affichage conditionnel de l'erreur si elle existe -->
        <?php if (!empty($error_message)): ?>
            <div class="error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Identifiant administrateur</label>
                <input type="text" id="username" name="username" required autocomplete="off" placeholder="Ex: dev@gmail.com">
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            
            <input type="submit" class="btn-primary" value="Se connecter à l'espace">
        </form>
    </div>

</body>
</html>