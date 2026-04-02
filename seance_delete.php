<?php
session_start();
require_once 'config.php';

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}

if (!isset($_GET['id'])) {
    http_response_code(400);
    exit("ID requis");
}

$id = (int)$_GET['id'];
$conn = getDatabaseConnection();

$stmt = $conn->prepare("DELETE FROM seance WHERE idSeance = ?");
$stmt->execute([$id]);

echo "OK";
