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

// Récupérer les cours en fonction du rôle
if ($user_role === 'eleves') {
    // Récupérer le niveau et le groupe de l'élève
    $eleve_query = "SELECT niveau, groupe FROM eleves WHERE idEleves = :user_id";
    $eleve_stmt = $conn->prepare($eleve_query);
    $eleve_stmt->execute(['user_id' => $user_id]);
    $eleve = $eleve_stmt->fetch();

    // Récupérer les cours correspondant au niveau et au groupe de l'élève
    $query = "
        SELECT cours.idCours, cours.nom, profs.nom AS nomProf, profs.prenom AS prenomProf
        FROM cours
        JOIN profs ON cours.idProf = profs.idProf
        WHERE cours.niveau = :niveau AND cours.groupe = :groupe";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'niveau' => $eleve['niveau'],
        'groupe' => $eleve['groupe']
    ]);
    $cours = $stmt->fetchAll();
} elseif ($user_role === 'profs') {
    // Récupérer les cours administrés par le professeur
    $query = "
        SELECT cours.idCours, cours.nom, cours.niveau, cours.groupe
        FROM cours
        WHERE cours.idProf = :user_id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['user_id' => $user_id]);
    $cours = $stmt->fetchAll();
} elseif ($user_role === 'admin') {
    // Récupérer tous les cours
    $query = "SELECT idCours, nom FROM cours";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $cours = $stmt->fetchAll();
} else {
    $cours = []; // Pas de cours pour les autres rôles
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Cours</title>
    <?php include("links.php") ?>

</head>
<body>
        <?php include("navbar.php") ?>
<div class="main-content">

    <div class="container mt-5">
    <div class="hero-section">
        <h1>Mes Cours</h1>
    </div>

        <?php if ($user_role === 'eleves' || $user_role === 'profs'): ?>
            <?php if (!empty($cours)): ?>
                <div class="row">
                    <?php foreach ($cours as $coursItem): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($coursItem['nom']); ?></h5>
                                    <p class="card-text">
                                        <?php if ($user_role === 'eleves'): ?>
                                            Professeur : <?= htmlspecialchars($coursItem['prenomProf'] . ' ' . $coursItem['nomProf']); ?>
                                        <?php elseif ($user_role === 'profs'): ?>
                                            Niveau : <?= htmlspecialchars($coursItem['niveau']); ?>, Groupe : <?= htmlspecialchars($coursItem['groupe']); ?>
                                        <?php endif; ?>
                                    </p>
                                    <a href="cours.php?id=<?= $coursItem['idCours']; ?>" class="btn btn-primary">Accéder au cours</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-center">Vous n'êtes inscrit à aucun cours.</p>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-center">Vous ne suivez pas de cours.</p>
        <?php endif; ?>
    </div>




</body>
</html>