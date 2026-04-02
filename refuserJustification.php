<?php
require 'config.php';

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sécuriser l'entrée
    $conn = getDatabaseConnection();

    // Mettre à jour la justification pour indiquer qu'elle est refusée
    $query = "UPDATE justifications SET accepte = 0 WHERE idJustification = :id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['id' => $id]);

    // Rediriger vers la page administrative avec un message de succès
    header("Location: administratif.php?success=1");
    exit();
} else {
    // Rediriger si aucun ID n'est fourni
    header("Location: administratif.php?error=1");
    exit();
}
?>