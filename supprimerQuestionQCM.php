<?php
require("config.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

// Vérifier si l'utilisateur est un professeur
if ($_SESSION['user_role'] !== 'profs') {
    die("Accès interdit.");
}

// Récupérer les IDs
if (!isset($_GET['idQuestion']) || !isset($_GET['idQcm'])) {
    die("ID de la question ou du QCM manquant.");
}
$idQuestion = intval($_GET['idQuestion']);
$idQcm = intval($_GET['idQcm']);

// Supprimer les réponses associées à la question
$query = "DELETE FROM reponsesqcm WHERE idQuestion = :idQuestion";
$stmt = $conn->prepare($query);
$stmt->execute(['idQuestion' => $idQuestion]);

// Supprimer la question
$query = "DELETE FROM questionsqcm WHERE idQuestion = :idQuestion";
$stmt = $conn->prepare($query);
$stmt->execute(['idQuestion' => $idQuestion]);

// Redirection après suppression
header("Location: modifierQCM.php?idQcm=" . $idQcm);
exit();