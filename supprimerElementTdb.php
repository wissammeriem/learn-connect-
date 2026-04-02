<?php
require 'config.php';

if (isset($_GET['id'])) {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        header("Location: accueil.php");
        exit();
    }

    $id = intval($_GET['id']);
    $conn = getDatabaseConnection();

    $query = "DELETE FROM tableauDeBord WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['id' => $id]);

    header("Location: index.php?success=1");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>