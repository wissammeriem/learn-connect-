<?php
require("config.php");

// Vérifier si l'utilisateur est connecté et est un professeur
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'profs') {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();

// Vérifier si les données nécessaires sont présentes
if (!isset($_POST['idSeance'], $_POST['contenu'])) {
    die("Données manquantes.");
}

$idSeance = intval($_POST['idSeance']);
$contenu = trim($_POST['contenu']);
$idCours = intval($_POST['idCours']);

// Mettre à jour le contenu de la séance
$query = "UPDATE seance SET contenu = :contenu WHERE idSeance = :idSeance";
$stmt = $conn->prepare($query);
$stmt->execute([
    'contenu' => $contenu,
    'idSeance' => $idSeance
]);

// Rediriger vers la page du cours
header("Location: cours.php?id=" . $idCours . "&onglet=seances");
exit();