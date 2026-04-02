<?php
require_once 'config.php';

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}

// Vérifie que l'ID de la séance est bien fourni
if (!isset($_GET['idSeance'])) {
    die("ID de séance manquant");
}

$id = intval($_GET['idSeance']);

// Vérifie que la séance existe
$stmt = $conn->prepare("SELECT * FROM seance WHERE idSeance = ?");
$stmt->execute([$id]);
$seance = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$seance) {
    die("Séance introuvable");
}

// Supprimer la séance
$stmt = $conn->prepare("DELETE FROM seance WHERE idSeance = ?");
$stmt->execute([$id]);

// Redirection après suppression
header("Location: EDT.php?message=seance_supprimee");
exit;

