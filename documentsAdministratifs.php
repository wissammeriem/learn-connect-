<?php
require 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Récupérer les documents administratifs
if ($user_role === 'eleves') {
    $docs_query = "SELECT * FROM docadmin WHERE idEleve = 0 OR idEleve = :user_id";
    $docs_stmt = $conn->prepare($docs_query);
    $docs_stmt->execute(['user_id' => $user_id]);
} elseif ($user_role === 'tuteurs') {
    // Récupérer l'élève supervisé
    $eleve_query = "SELECT idEleve FROM tuteurs WHERE idTuteur = :user_id";
    $eleve_stmt = $conn->prepare($eleve_query);
    $eleve_stmt->execute(['user_id' => $user_id]);
    $eleve_id = $eleve_stmt->fetchColumn();

    $docs_query = "SELECT * FROM docadmin WHERE idEleve = 0 OR idEleve = :eleve_id";
    $docs_stmt = $conn->prepare($docs_query);
    $docs_stmt->execute(['eleve_id' => $eleve_id]);
} elseif ($user_role === 'admin') {
    $docs_query = "SELECT * FROM docadmin";
    $docs_stmt = $conn->prepare($docs_query);
    $docs_stmt->execute();
}
$documents = $docs_stmt->fetchAll();


?>

<html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administratif</title>
    <?php include("links.php"); ?>
</head>
<body>
<?php include("navbar.php"); ?>

<div class="main-content">
    <div class="container mt-5">
        <div class="hero-section">
            <h1>Documents Administratifs</h1>
    </div>

<!-- Pour les élèves et tuteurs -->
<?php if ($user_role === 'eleves' || $user_role === 'tuteurs'): ?>
    <table class="table table-striped">
        <tbody>
            <?php foreach ($documents as $doc): ?>
                <tr>
                    <td>
                        <a href="uploads/<?= htmlspecialchars($doc['docPath']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                            <?= htmlspecialchars($doc['nomDocAdmin']); ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<!-- Pour les administrateurs -->
<?php elseif ($user_role === 'admin'): ?>
    <table class="table table-striped">
        <tbody>
            <?php foreach ($documents as $doc): ?>
                <tr>
                    <td>
                        <a href="uploads/<?= htmlspecialchars($doc['docPath']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                            <?= htmlspecialchars($doc['nomDocAdmin']); ?>
                        </a>
                    </td>
                    <td>
                        <a href="supprimerDocAdmin.php?id=<?= $doc['idDocAdmin']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce document ?')">
                            <i class="bi bi-trash"></i> Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table> <br><br>
    <h2>Ajouter un Document Administratif</h2>
    <div class="card">
        <form action="uploadDocAdmin.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nomDocAdmin" class="form-label">Nom du document</label>
                <input type="text" name="nomDocAdmin" id="nomDocAdmin" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="docFile" class="form-label">Sélectionnez un fichier</label>
                <input type="file" name="docFile" id="docFile" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="eleveId" class="form-label">Attribuer à un élève (optionnel)</label>
                <select name="eleveId" id="eleveId" class="form-select">
                    <option value="0">Tous les élèves</option>
                    <?php
                    // Récupérer la liste des élèves
                    $eleves_query = "SELECT idEleves, nom, prenom FROM eleves";
                    $eleves_stmt = $conn->prepare($eleves_query);
                    $eleves_stmt->execute();
                    $eleves = $eleves_stmt->fetchAll();
                    foreach ($eleves as $eleve): ?>
                        <option value="<?= $eleve['idEleves']; ?>">
                            <?= htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
    </div>
<?php endif; ?>


</div>

</html>