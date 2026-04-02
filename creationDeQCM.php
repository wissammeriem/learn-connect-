<?php
require("config.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Vérifier si l'utilisateur a le rôle de professeur
if ($user_role !== 'profs') {
    die("Accès interdit : vous devez être professeur pour créer un QCM.");
}

// Vérifier si le formulaire a été soumis  
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer le nom du QCM
    $libelleQcm = htmlspecialchars(trim($_POST['libelleQcm']));
    $idCours = intval($_POST['idCours']);

    // Vérifier que le nom du QCM n'est pas vide
    if (empty($libelleQcm)) {
        die("Erreur : Le nom du QCM ne peut pas être vide.");
    }

    // Insérer le QCM dans la base de données
    $query = "INSERT INTO qcm (libelleQcm, idCours) VALUES (:libelleQcm, :idCours)";
    $stmt = $conn->prepare($query);
    $stmt->execute(['libelleQcm' => $libelleQcm, 'idCours' => $idCours]);

    // Récupérer l'idQcm du QCM inséré
    $idQcm = $conn->lastInsertId();

    // Rediriger vers la page de modification des QCM
    header("Location: modifierQCM.php?idQcm=" . $idQcm);
    exit();
}
?>