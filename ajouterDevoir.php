<?php
require("config.php");

// Vérifier si l'utilisateur est connecté et est un professeur
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'profs') {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();

// Vérifier si les données nécessaires sont présentes
if (!isset($_POST['titre'], $_POST['description'], $_POST['dateMax'], $_POST['idCours'])) {
    die("Données manquantes.");
}

$titre = trim($_POST['titre']);
$description = trim($_POST['description']);
$dateMax = trim($_POST['dateMax']);
$idCours = intval($_POST['idCours']);

// Ajouter le devoir
$query = "INSERT INTO devoir (titre, description, dateMax, idCours) VALUES (:titre, :description, :dateMax, :idCours)";
$stmt = $conn->prepare($query);
$stmt->execute([
    'titre' => $titre,
    'description' => $description,
    'dateMax' => $dateMax,
    'idCours' => $idCours
]);

// Rediriger vers la page des évaluations
header("Location: cours.php?id=$idCours&onglet=evaluations&eval=rendu");
exit();