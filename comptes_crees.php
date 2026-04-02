<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: accueil.php');
    exit;
}

$comptes = $_SESSION['comptes_crees'] ?? [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Comptes créés (session)</title>
    <?php include("links.php"); ?>
</head>
<body>
<?php include("navbar.php"); ?>
<div class="main-content">
<div class="container mt-4">
    <h2>Liste des comptes créés</h2>
    <?php if (empty($comptes)): ?>
        <p>Aucun compte créé pour le moment.</p>
    <?php else: ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Email</th>
                <th>Mot de passe (en clair)</th>
                <th>Rôle</th>
                <th>Date de création</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comptes as $compte): ?>
            <tr>
                <td><?= htmlspecialchars($compte['email']) ?></td>
                <td><?= htmlspecialchars($compte['mot_de_passe']) ?></td>
                <td><?= htmlspecialchars($compte['role']) ?></td>
                <td><?= htmlspecialchars($compte['date_creation']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <a href="ajouter_utilisateur.php" class="btn btn-primary">Retour à l'ajout</a>
</div>
</div>
</body>
</html>
