<?php
require("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'profs') {
    header("Location: accueil.php");
    exit();
}

if (!isset($_POST['idDocCours']) || !isset($_POST['idCours'])) {
    header("Location: accueil.php");
    exit();
}

$idDocCours = intval($_POST['idDocCours']);
$idCours = intval($_POST['idCours']);

$conn = getDatabaseConnection();

// Récupérer l'état actuel
$query = "SELECT visible FROM doccours WHERE idDocCours = :idDocCours";
$stmt = $conn->prepare($query);
$stmt->execute(['idDocCours' => $idDocCours]);
$visible = $stmt->fetchColumn();

$newVisible = ($visible == 1) ? 0 : 1;

// Mettre à jour la visibilité
$query = "UPDATE doccours SET visible = :visible WHERE idDocCours = :idDocCours";
$stmt = $conn->prepare($query);
$stmt->execute([
    'visible' => $newVisible,
    'idDocCours' => $idDocCours
]);

header("Location: cours.php?id=$idCours&onglet=documents");
exit();