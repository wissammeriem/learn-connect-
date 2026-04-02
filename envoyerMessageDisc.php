<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
        exit();
    }

    $idCours = intval($_POST['idCours']);
    $idEnvoyeur = intval($_POST['idEnvoyeur']);
    $typeEnvoyeur = $_POST['typeEnvoyeur']; // 'eleves' ou 'profs'
    $contenu = htmlspecialchars($_POST['contenu']);

    // Vérifier que le type d'envoyeur est valide
    if (!in_array($typeEnvoyeur, ['eleves', 'profs'])) {
        die("Type d'envoyeur invalide.");
    }

    $conn = getDatabaseConnection();
    $query = "INSERT INTO discussion (idEnvoyeur, typeEnvoyeur, contenu, idCours, dateEnvoi) 
              VALUES (:idEnvoyeur, :typeEnvoyeur, :contenu, :idCours, NOW())";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'idEnvoyeur' => $idEnvoyeur,
        'typeEnvoyeur' => $typeEnvoyeur,
        'contenu' => $contenu,
        'idCours' => $idCours
    ]);

    header("Location: cours.php?id=$idCours&onglet=discussion");
    exit();
}
?>