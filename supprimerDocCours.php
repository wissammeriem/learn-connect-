<?php
require("config.php");

// Vérifier si l'utilisateur est connecté
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

// Vérifier si l'utilisateur est un professeur ou un administrateur
if ($_SESSION['user_role'] !== 'profs' && $_SESSION['user_role'] !== 'admin') {
    die("Accès interdit.");
}

$conn = getDatabaseConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Vérifier si l'ID du document est fourni
if (!isset($_GET['id'])) {
    die("ID du document manquant.");
}

$idDocCours = intval($_GET['id']);

// Récupérer les informations du document
$query = "SELECT * FROM doccours WHERE idDocCours = :idDocCours";
$stmt = $conn->prepare($query);
$stmt->execute(['idDocCours' => $idDocCours]);
$document = $stmt->fetch();

if (!$document) {
    die("Document introuvable.");
}

// Vérifier si l'utilisateur est autorisé à supprimer ce document
if ($user_role === 'profs') {
    // Vérifier si le professeur est propriétaire du cours
    $query = "SELECT * FROM cours WHERE idCours = :idCours AND idProf = :idProf";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'idCours' => $document['idCours'],
        'idProf' => $user_id
    ]);
    $cours = $stmt->fetch();

    if (!$cours) {
        die("Vous n'êtes pas autorisé à supprimer ce document.");
    }
} elseif ($user_role !== 'admin') {
    die("Vous n'êtes pas autorisé à supprimer ce document.");
}

// Supprimer le fichier du serveur
$filePath = "uploads/docCours/" . $document['docPath'];
if (file_exists($filePath)) {
    unlink($filePath);
}

// Supprimer le document de la base de données
$query = "DELETE FROM doccours WHERE idDocCours = :idDocCours";
$stmt = $conn->prepare($query);
$stmt->execute(['idDocCours' => $idDocCours]);

// Rediriger vers la page du cours
header("Location: cours.php?id=" . $document['idCours'] . "&onglet=documents");
exit();