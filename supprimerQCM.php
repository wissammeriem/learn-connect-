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

// Récupérer l'ID du QCM
if (!isset($_GET['idQcm'])) {
    die("ID du QCM manquant.");
}
$idQcm = intval($_GET['idQcm']);

// Supprimer les réponses associées
$query = "DELETE FROM reponsesqcm WHERE idQuestion IN (SELECT idQuestion FROM questionsqcm WHERE idQcm = :idQcm)";
$stmt = $conn->prepare($query);
$stmt->execute(['idQcm' => $idQcm]);

// Supprimer les questions associées
$query = "DELETE FROM questionsqcm WHERE idQcm = :idQcm";
$stmt = $conn->prepare($query);
$stmt->execute(['idQcm' => $idQcm]);

// Supprimer le QCM
$query = "DELETE FROM qcm WHERE idQcm = :idQcm";
$stmt = $conn->prepare($query);
$stmt->execute(['idQcm' => $idQcm]);

// Redirection après suppression
header("Location: cours.php?onglet=evaluations&id=" . $_GET['idCours']."&eval=qcm");
exit();