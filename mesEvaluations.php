<?php
require("config.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] !== 'eleves' && $_SESSION['user_role'] !== 'profs')) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Récupérer les QCM de tous les cours de l'élève (avec idCours)
$query = "
    SELECT q.idQcm, q.libelleQcm, q.idCours, c.nom AS nomCours
    FROM qcm q
    JOIN cours c ON q.idCours = c.idCours
    JOIN eleves e ON e.niveau = c.niveau AND e.groupe = c.groupe
    WHERE e.idEleves = :user_id";
$stmt = $conn->prepare($query);
$stmt->execute(['user_id' => $user_id]);
$qcm = $stmt->fetchAll();

// Récupérer les devoirs de tous les cours de l'élève
$query = "
    SELECT d.idDevoir, d.titre, d.dateMax, c.nom AS nomCours
    FROM devoir d
    JOIN cours c ON d.idCours = c.idCours
    JOIN eleves e ON e.niveau = c.niveau AND e.groupe = c.groupe
    WHERE e.idEleves = :user_id
    ORDER BY d.dateMax ASC";
$stmt = $conn->prepare($query);
$stmt->execute(['user_id' => $user_id]);
$devoirs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes évaluations</title>
    <?php include("links.php") ?>
</head>
<body>
    <?php include("navbar.php") ?>
<div class="main-content">

    <div class="container mt-5">
    <div class="hero-section">

        <h1>Mes Évaluations</h1>
    </div>

        <!-- Section QCM -->
        <h2>QCM</h2>
        <?php if (!empty($qcm)): ?>
            <ul class="list-group mb-4">
                <?php foreach ($qcm as $qcmItem): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">
                                <?php
                                // Vérifier si l'élève a déjà une note pour ce QCM
                                $dejaFait = false;
                                if ($user_role === 'eleves') {
                                    $query = "SELECT COUNT(*) FROM notes WHERE idEleve = :idEleve AND idCours = :idCours AND libelle = :libelle";
                                    $stmtNote = $conn->prepare($query);
                                    $stmtNote->execute([
                                        'idEleve' => $user_id,
                                        'idCours' => $qcmItem['idCours'],
                                        'libelle' => "QCM : " . $qcmItem['libelleQcm']
                                    ]);
                                    $dejaFait = $stmtNote->fetchColumn() > 0;
                                }
                                ?>

                                <?php if ($user_role === 'eleves' && $dejaFait): ?>
                                    <span class="text-muted"><?= htmlspecialchars($qcmItem['libelleQcm']); ?> (déjà fait)</span>
                                <?php else: ?>
                                    <a href='voirQCM.php?id=<?= htmlspecialchars($qcmItem['idQcm']); ?>&idCours=<?= $qcmItem['idCours']; ?>' class="text-decoration-none">
                                        <?= htmlspecialchars($qcmItem['libelleQcm']); ?>
                                    </a>
                                <?php endif; ?>
                            </h5>
                            <small class="text-secondary">Cours : <?= htmlspecialchars($qcmItem['nomCours']); ?></small>
                        </div>
                        <?php if ($user_role === 'profs'): ?>
                            <div>
                                <a href='modifierQCM.php?idQcm=<?= htmlspecialchars($qcmItem['idQcm']); ?>' class="btn btn-warning btn-sm">Modifier</a>
                                <a href='supprimerQCM.php?id=<?= htmlspecialchars($qcmItem['idQcm']); ?>' class="btn btn-danger btn-sm">Supprimer</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Aucun QCM disponible.</p>
        <?php endif; ?>

        <!-- Section Devoirs -->
        <h2>Devoirs</h2>
        <?php if (!empty($devoirs)): ?>
            <ul class="list-group">
                <?php foreach ($devoirs as $devoir): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= htmlspecialchars($devoir['titre']); ?></strong>
                            <br>
                            <small>Cours : <?= htmlspecialchars($devoir['nomCours']); ?></small>
                            <br>
                            <small>Date limite : <?= htmlspecialchars($devoir['dateMax']); ?></small>
                        </div>
                        <a href="voirDevoir.php?id=<?= htmlspecialchars($devoir['idDevoir']); ?>" class="btn btn-primary btn-sm">Voir</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Aucun devoir disponible.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>