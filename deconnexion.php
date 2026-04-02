<?php
require 'config.php';

// Vérifier si une session est active avant de la détruire
if (session_status() === PHP_SESSION_ACTIVE) {
    session_unset(); // Supprime toutes les variables de session
    session_destroy(); // Détruit la session
}

// Rediriger vers la page d'accueil ou la page de connexion
header("Location: accueil.php");
exit();
?>