<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
        exit();
    }

    $id = intval($_POST['id']);
    $contenu = htmlspecialchars($_POST['contenu']);
    $conn = getDatabaseConnection();

    $query = "UPDATE tableauDeBord SET contenu = :contenu WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['contenu' => $contenu, 'id' => $id]);

    header("Location: index.php?success=1");
    exit();
} elseif (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn = getDatabaseConnection();

    $query = "SELECT * FROM tableauDeBord WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['id' => $id]);
    $element = $stmt->fetch();
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un élément</title>
</head>
<body>
    <?php include("links.php") ?>

<div class="main-content">

    <div class="container mt-5">
        <h1>Modifier un élément</h1>
        <form action="modifierElement.php" method="POST">
            <input type="hidden" name="id" value="<?= $element['id']; ?>">
            <div class="mb-3">
                <label for="contenu" class="form-label">Contenu</label>
                <input type="text" name="contenu" id="contenu" class="form-control" value="<?= htmlspecialchars($element['contenu']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Modifier</button>
        </form>
    </div>
</div>
</body>
</html>