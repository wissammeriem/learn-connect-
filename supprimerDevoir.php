<?php
require("config.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: connexion.php");
    exit();
}

// Vérifier si l'utilisateur est un professeur
if ($_SESSION['user_role'] !== 'profs') {
    die("Accès interdit.");
}

// Récupérer l'ID du devoir
if (!isset($_GET['idDevoir'])) {
    die("ID du devoir manquant.");
}
$idDevoir = intval($_GET['id']);

// Récupérer l'ID du cours
if (!isset($_GET['idCours'])) {
    die("ID du cours manquant.");
}
$idCours = intval($_GET['idCours']);

// Supprimer le devoir
$query = "DELETE FROM devoir WHERE idDevoir = :idDevoir";
$stmt = $conn->prepare($query);
$stmt->execute(['idDevoir' => $idDevoir]);

// Redirection après suppression
header("Location: cours.php?onglet=evaluations&id=" . $idCours . "&eval=rendu");
exit();