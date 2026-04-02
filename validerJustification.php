<?php
require 'config.php';

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn = getDatabaseConnection();

    $query = "UPDATE justifications SET accepte = 1 WHERE idJustification = :id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['id' => $id]);

    header("Location: administratif.php?success=1");
    exit();
}
?>