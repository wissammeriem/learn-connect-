<?php
require_once 'config.php';


// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}

try {
    $countAdmins = $conn->query("SELECT COUNT(*) FROM admin")->fetchColumn();
    $countProfs = $conn->query("SELECT COUNT(*) FROM profs")->fetchColumn();
    $countEleves = $conn->query("SELECT COUNT(*) FROM eleves")->fetchColumn();
    $countTuteurs = $conn->query("SELECT COUNT(*) FROM tuteurs")->fetchColumn();
    $countCours = $conn->query("SELECT COUNT(*) FROM cours")->fetchColumn();
    $countSeances = $conn->query("SELECT COUNT(*) FROM seance")->fetchColumn();
    $elevesParNiveau = $conn->query("SELECT niveau, COUNT(*) AS total FROM eleves GROUP BY niveau ORDER BY niveau")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des statistiques : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques | Admin - LearnConnect</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include("links.php"); ?>
</head>
<body>
<?php include("navbar.php"); ?>

<div class="main-content">

    <div class="container mt-5">
        <div class="hero-section">
            <h1><i class="bi bi-bar-chart"></i> Statistiques Admin</h1>
        </div>
    </div>

<div class="container mt-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-shield-lock stat-icon"></i>
                <h5>Admins</h5>
                <h3><?= $countAdmins ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-person-circle stat-icon"></i>
                <h5>Professeurs</h5>
                <h3><?= $countProfs ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-mortarboard stat-icon"></i>
                <h5>Élèves</h5>
                <h3><?= $countEleves ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-briefcase stat-icon"></i>
                <h5>Tuteurs</h5>
                <h3><?= $countTuteurs ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-journal-text stat-icon"></i>
                <h5>Cours</h5>
                <h3><?= $countCours ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-calendar-check stat-icon"></i>
                <h5>Séances</h5>
                <h3><?= $countSeances ?></h3>
            </div>
        </div>
    </div>

    <h3 class="section-title mt-5">Répartition des élèves par niveau</h3>
    <div class="table-responsive mt-3">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Niveau</th>
                    <th>Nombre d'élèves</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($elevesParNiveau as $niveau): ?>
                <tr>
                    <td><?= htmlspecialchars($niveau['niveau']) ?></td>
                    <td><?= $niveau['total'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

