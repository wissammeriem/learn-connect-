<?php
require_once("config.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$emailDestinataire = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';
$idCours = isset($_GET['idCours']) ? htmlspecialchars($_GET['idCours']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Message</title>
    <?php include("links.php"); ?>
</head>
<body>
    <?php include("navbar.php"); ?>
    <div class="main-content">

    <div class="container mt-5">
        <h1>Nouveau Message</h1>
        <form action="envoyermessage.php" method="POST">
            <div class="mb-3">
                <label for="emailDestinataire" class="form-label">Adresse e-mail du destinataire</label>
                <input type="email" name="emailDestinataire" id="emailDestinataire" class="form-control" value="<?= $emailDestinataire; ?>" required>
            </div>
            <div class="mb-3">
                <label for="contenu" class="form-label">Message</label>
                <textarea name="contenu" id="contenu" class="form-control" rows="5" required></textarea>
            </div>
            <input type="hidden" name="idCours" value="<?= $idCours; ?>">
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    </div>
    </div>
</body>
</html>