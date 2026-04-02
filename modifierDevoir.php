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
    die("Accès interdit : vous devez être professeur pour modifier un QCM.");
}

// Récupérer l'ID du devoir
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['idDevoir'])) {
    $idDevoir = intval($_GET['idDevoir']);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idDevoir'])) {
    $idDevoir = intval($_POST['idDevoir']);
} else {
    die("Erreur : ID du devoir manquant ou invalide.");
}


// Récupérer les informations du devoir
$query = "SELECT * FROM devoir WHERE idDevoir = :idDevoir";
$stmt = $conn->prepare($query);
$stmt->execute(['idDevoir' => $idDevoir]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($rows)) {
    die("Erreur : Devoir introuvable.");
}

// Si le formulaire est soumis, mettre à jour les informations du devoir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $dateMax = trim($_POST['dateMax']);

    $query = "UPDATE devoir SET titre = :titre, description = :description, dateMax = :dateMax WHERE idDevoir = :idDevoir";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'titre' => $titre,
        'description' => $description,
        'dateMax' => $dateMax,
        'idDevoir' => $idDevoir
    ]);

    // Rediriger vers la page des évaluations après modification
    header("Location: cours.php?onglet=evaluations&id=" . $_GET['idCours'] . "&eval=rendu");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modification du QCM</title>
    <?php include("links.php"); ?>
</head>
<body>
    <?php include("navbar.php"); ?>

<div class="main-content">

    <div class="container mt-5">
        <h1>Modification du Devoir</h1>
        <form action="" method="POST">
            <input type="hidden" name="idQcm" value="<?= $idQcm; ?>">
            <div class="mb-3">
                <label for="titre" class="form-label">Titre du Devoir</label>
                <input type="text" name="titre" id="titre" class="form-control" 
                       value="<?= htmlspecialchars($rows[0]['titre']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="coefDevoir" class="form-label">Coefficient du QCM</label>
                <input type="number" name="coefDevoir" id="coefDevoir" class="form-control" 
                       value='<?= htmlspecialchars($rows[0]['coef']); ?>' required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description du QCM</label>
                <input type="text" name="description" id="" class="form-control" 
                       value='<?= htmlspecialchars($rows[0]['description']); ?>' required>
            </div>
            <div class="mb-3">
                <label for="dateMax" class="form-label">Date Limite</label>
                <input type="datetime-local" name="dateMax" id="dateMax" class="form-control"
                        value='<?= htmlspecialchars($rows[0]['dateMax']); ?>' required>
            </div>
            <input type="hidden" name="idDevoir" value="<?= $idDevoir; ?>">
            <button type="submit" class="btn btn-primary" name="changerLibelle">Modifier</button> 
        </form>
    </div>
</div>
</body>
</html>