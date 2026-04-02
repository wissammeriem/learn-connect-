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
if (!isset($_GET['idReponse']) || !isset($_GET['idQcm']) || !isset($_GET['idQuestion'])) {
    die("ID de la réponse, de la question ou du QCM manquant.");
}
$idReponse = intval($_GET['idReponse']);
$idQcm = intval($_GET['idQcm']);
$idQuestion = intval($_GET['idQuestion']);

// Supprimer la réponse
$query = "DELETE FROM reponsesqcm WHERE idReponse = :idReponse";
$stmt = $conn->prepare($query);
$stmt->execute(['idReponse' => $idReponse]);

// Redirection après suppression
header("Location: modifierQCM.php?idQcm=" . $idQcm);
exit();