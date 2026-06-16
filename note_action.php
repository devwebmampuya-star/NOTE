<?php
// Chargement du gestionnaire d'infrastructure réseau/base de données
require_once 'config.php';

// Blocage immédiat des requêtes si le jeton de sécurité admin n'est pas instancié
if (!isset($_SESSION['user_admin'])) {
    header('Location: login.php');
    exit;
}

// Interception stricte : Seuls les appels acheminés par méthode POST sont acceptés
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage superficiel des variables récupérées du formulaire
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $id_note = isset($_POST['id_note']) ? intval($_POST['id_note']) : null;

    // Validation du contenu obligatoire des variables métiers
    if (!empty($title) && !empty($content)) {
        
        if ($id_note) {
            // SCÉNARIO A : RÉVISION. Mise à jour de l'existant et forçage de updated_at au temps présent (NOW())
            $sql = "UPDATE notes SET title = :title, content = :content, updated_at = NOW() WHERE id_note = :id_note";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title'   => $title,
                ':content' => $content,
                ':id_note' => $id_note
            ]);
        } else {
            // SCÉNARIO B : INSERTIION. Enregistrement initial d'un élément libre
            $timestamp = date('Y-m-d H:i:s'); // Génération d'une string date uniforme
            $sql = "INSERT INTO notes (title, content, created_at, updated_at) VALUES (:title, :content, :created_at, :updated_at)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title'      => $title,
                ':content'    => $content,
                ':created_at' => $timestamp,
                ':updated_at' => $timestamp
            ]);
        }
    }
}

// Redirection unifiée vers l'accueil (index.php) pour afficher le flux de notes rafraîchi
header('Location: index.php');
exit;
?>