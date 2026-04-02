<?php
require 'config.php';
include("links.php");
include("navbar.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
        exit();
    }

    $contenu = htmlspecialchars($_POST['contenu']);
    $conn = getDatabaseConnection();

    $query = "INSERT INTO tableauDeBord (contenu) VALUES (:contenu)";
    $stmt = $conn->prepare($query);
    $stmt->execute(['contenu' => $contenu]);

    header("Location: index.php?success=1");
    exit();
}
?>