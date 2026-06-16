<?php
// Liaison avec le fichier contenant l'initialisation de la session active
require_once 'config.php';

// Écrasement complet du tableau global de session
$_SESSION = array();

// Ordre de destruction de l'empreinte de la session sur l'environnement serveur
session_destroy();

// Redirection immédiate vers l'écran d'identification publique
header('Location: login.php');
exit;
?>