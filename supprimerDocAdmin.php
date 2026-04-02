<?php
require 'config.php';
session_start();

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}

// Vérifier que l'ID du document est fourni
if (!isset($_GET['id'])) {
    die("ID du document manquant.");
}

$idDocAdmin = intval($_GET['id']);

$conn = getDatabaseConnection();

// Récupérer le document pour obtenir le chemin du fichier
$query = "SELECT * FROM docadmin WHERE idDocAdmin = :idDocAdmin";
$stmt = $conn->prepare($query);
$stmt->execute(['idDocAdmin' => $idDocAdmin]);
$document = $stmt->fetch();

if (!$document) {
    die("Document introuvable.");
}

// Supprimer le fichier du serveur
$filePath = "uploads/" . $document['docPath'];
if (file_exists($filePath)) {
    unlink($filePath);
}

// Supprimer l'entrée de la base de données
$query = "DELETE FROM docadmin WHERE idDocAdmin = :idDocAdmin";
$stmt = $conn->prepare($query);
$stmt->execute(['idDocAdmin' => $idDocAdmin]);

// Rediriger vers la page des documents administratifs
header("Location: documentsAdministratifs.php");
exit();