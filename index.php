<?php
// ==========================================================================
// INITIALISATION ET ACCÈS SÉCURISÉ
// ==========================================================================
require_once 'config.php';

// Sécurité : Si l'administrateur n'est pas connecté, redirection immédiate vers la page de login
if (!isset($_SESSION['user_admin'])) {
    header('Location: login.php');
    exit;
}

// ==========================================================================
// INTERCEPTION DES ACTIONS DE L'APPLICATION (GET)
// ==========================================================================

// 1. Action : Préparation du formulaire en mode Modification (Édition)
$editing_note = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM notes WHERE id_note = :id LIMIT 1");
    $stmt->execute([':id' => intval($_GET['id'])]);
    $editing_note = $stmt->fetch();
}

// 2. Action : Suppression sécurisée d'une note
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM notes WHERE id_note = :id");
    $stmt->execute([':id' => intval($_GET['id'])]);
    header('Location: index.php'); // Redirection propre pour vider les paramètres d'URL
    exit;
}

// ==========================================================================
// MOTEUR DE RECHERCHE ET CHARGEMENT DES NOTES
// ==========================================================================
$search_query = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    // Mode Recherche : On filtre via l'index FULLTEXT MySQL
    $search_query = trim($_GET['search']);
    $stmt = $pdo->prepare("SELECT *, MATCH(title, content) AGAINST(:search IN NATURAL LANGUAGE MODE) as score 
                           FROM notes 
                           WHERE MATCH(title, content) AGAINST(:search IN NATURAL LANGUAGE MODE) 
                           ORDER BY score DESC");
    $stmt->execute([':search' => $search_query]);
    $notes = $stmt->fetchAll();
} else {
    // Mode Standard : On charge l'intégralité des notes, les plus récentes en premier
    $stmt = $pdo->query("SELECT * FROM notes ORDER BY updated_at DESC");
    $notes = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - NoteFlow Pro</title>
    <!-- Importation de la police Google Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- LIEN VERS LE FICHIER DE STYLE SÉPARÉ -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body"> <!-- Utilisation de la disposition en colonnes (Flexbox) -->

    <!-- ==========================================================================
       SIDEBAR GAUCHE : FORMULAIRE DYNAMIQUES (AJOUT / MODIFICATION)
       ========================================================================== */ -->
    <div class="sidebar">
        <!-- Le titre change dynamiquement selon le mode d'utilisation -->
        <h3><?php echo $editing_note ? 'Modifier la Note' : 'Créer une note'; ?></h3>
        
        <form action="note_action.php" method="POST">
            <!-- Si on édite, on envoie discrètement l'ID de la note via un champ caché -->
            <?php if ($editing_note): ?>
                <input type="hidden" name="id_note" value="<?php echo $editing_note['id_note']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="title">Titre de la note</label>
                <input type="text" id="title" name="title" required value="<?php echo $editing_note ? htmlspecialchars($editing_note['title']) : ''; ?>" placeholder="Ex: Réunion d'équipe" autocomplete="off">
            </div>
            
            <div class="form-group">
                <label for="content">Contenu de la note</label>
                <textarea id="content" name="content" required placeholder="Saisissez vos textes, notes ou listes de tâches..."><?php echo $editing_note ? htmlspecialchars($editing_note['content']) : ''; ?></textarea>
            </div>
            
            <button type="submit" class="btn-primary"><?php echo $editing_note ? 'Enregistrer les modifications' : 'Ajouter au carnet'; ?></button>
            
            <!-- Si on est en édition, afficher un bouton d'annulation pour revenir au mode création -->
            <?php if ($editing_note): ?>
                <a href="index.php" class="btn-secondary">Annuler les modifications</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- ==========================================================================
       CONTENU DROIT : BARRE DE RECHERCHE ET GRID DES CARTES
       ========================================================================== */ -->
    <div class="main-content">
        
        <!-- En-tête du tableau de bord avec bouton de déconnexion sécurisé -->
        <div class="header-bar">
            <h2>Espace d'Administration</h2>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Voulez-vous vraiment rompre la session ?');">Déconnexion</a>
        </div>

        <!-- Composant de recherche textuelle -->
        <div class="search-wrapper">
            <form action="index.php" method="GET" style="display: flex; width: 100%;">
                <input type="text" name="search" placeholder="Rechercher dynamiquement une note ou un mot clé..." value="<?php echo htmlspecialchars($search_query); ?>" autocomplete="off">
                <button type="submit">Rechercher</button>
            </form>
        </div>

        <!-- Grille responsive d'affichage des cartes de notes -->
        <div class="notes-grid">
            <?php if (empty($notes)): ?>
                <!-- Si le tableau PHP est vide (0 résultat en base) -->
                <div class="empty-state">Aucun enregistrement trouvé dans votre carnet de notes.</div>
            <?php else: ?>
                <!-- Boucle de rendu dynamique des lignes SQL -->
                <?php foreach ($notes as $note): ?>
                    <div class="note-card">
                        
                        <!-- Actions rapides sur la carte -->
                        <div class="note-actions">
                            <a href="index.php?action=edit&id=<?php echo $note['id_note']; ?>" class="act-edit">Modifier</a>
                            <a href="index.php?action=delete&id=<?php echo $note['id_note']; ?>" class="act-delete" onclick="return confirm('Supprimer définitivement cette note ?');">Supprimer</a>
                        </div>
                        
                        <!-- Informations de la note -->
                        <h4><?php echo htmlspecialchars($note['title']); ?></h4>
                        <p><?php echo htmlspecialchars($note['content']); ?></p>
                        
                        <!-- Section dates (Métadonnées de suivi) -->
                        <div class="note-meta">
                            Créé le : <?php echo date('d/m/Y à H:i', strtotime($note['created_at'])); ?>
                            <!-- On affiche la date de mise à jour uniquement si elle diffère de la création -->
                            <?php if ($note['updated_at'] !== $note['created_at']): ?>
                                <br>Mis à jour le : <?php echo date('d/m/Y à H:i', strtotime($note['updated_at'])); ?>
                            <?php endif; ?>
                        </div>
                        
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
    </div>

</body>
</html>