<?php 
require_once ("config.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_role = $_SESSION['user_role'];

// Récupérer les éléments du tableau de bord
$query = "SELECT * FROM tableauDeBord";
$stmt = $conn->prepare($query);
$stmt->execute();
$tableauDeBord = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau d'affichage'</title>
    <?php include("links.php") ?>
    
</head>
<body>
<?php include("navbar.php") ?>
<div class="main-content">
    <div class="container mt-5">
    <div class="hero-section">
        <h1>Tableau d'affichage</h1>
    </div>

    <!-- Affichage des éléments du tableau d'affichage -->
        <table class="table table-striped">
            <tbody>
                <?php foreach ($tableauDeBord as $element): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($element['contenu']); ?>
                        </td>
                        <?php if ($user_role === 'admin'): ?>
                            <td>
                                <a href="modifierElementTdB.php?id=<?= $element['id']; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Modifier
                                </a>
                                <a href="supprimerElementTdB.php?id=<?= $element['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet élément ?')">
                                    <i class="bi bi-trash"></i> Supprimer
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>


        <?php if ($user_role === 'admin'): ?>
            <div class="card">
            <!-- Formulaire pour ajouter un nouvel élément -->
            <h2>Ajouter un élément</h2>
            <form action="ajouterElementTdB.php" method="POST">
                <div class="mb-3">
                    <label for="contenu" class="form-label">Contenu</label>
                    <input type="text" name="contenu" id="contenu" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </form>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>