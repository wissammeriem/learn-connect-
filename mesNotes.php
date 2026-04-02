<?php 
require_once ("config.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_role = $_SESSION['user_role'];
$user_id = $_SESSION['user_id'];

// Récupérer les notes de l'élève
$query = "SELECT notes.note, notes.coef, notes.libelle, cours.nom AS nomCours
          FROM notes
          JOIN eleves ON notes.idEleve = eleves.idEleves
          JOIN cours ON notes.idCours = cours.idCours
          WHERE notes.idEleve = :idEleve";
$stmt = $conn->prepare($query);
$stmt->bindParam(':idEleve', $user_id, PDO::PARAM_INT);
$stmt->execute();
$listeNotes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes notes</title>
    <?php include("links.php") ?>
</head>
<body>
    <?php include ("navbar.php") ?>

<div class="main-content">

    <div class="container mt-5">
    <div class="hero-section">

        <h1>Mes Notes</h1>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nom du cours</th>
                <th>Libellé</th>
                <th>Coefficient</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listeNotes as $note): ?>
                <tr>
                    <td><?= htmlspecialchars($note['nomCours']); ?></td>
                    <td><?= htmlspecialchars($note['libelle']); ?></td>
                    <td><?= htmlspecialchars($note['coef']); ?></td>
                    <td><?= htmlspecialchars($note['note']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>