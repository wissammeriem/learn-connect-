<?php
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

// Vérifier si l'utilisateur est admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die('Accès refusé');
}

// Vérifie si l'ID de la séance est fourni
if (!isset($_GET['idSeance'])) {
    die('ID de séance manquant');
}

$id = intval($_GET['idSeance']);

// Récupération des données de la séance
$stmt = $conn->prepare("SELECT * FROM seance WHERE idSeance = ?");
$stmt->execute([$id]);
$seance = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$seance) {
    die("Séance introuvable");
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idCours = $_POST['idCours'];
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $duree = $_POST['duree'];
    $contenu = $_POST['contenu'] ?? null;
    $salle = $_POST['salle'] ?? null;

    $datetimeDebut = new DateTime("$date $heure");
    $datetimeFin = clone $datetimeDebut;
    $datetimeFin->modify("+$duree minutes");

    $stmt = $conn->prepare("UPDATE seance SET idCours = ?, datetimeDebut = ?, datetimeFin = ?, salle = ?, contenu = ? WHERE idSeance = ?");
    $stmt->execute([
        $idCours,
        $datetimeDebut->format('Y-m-d H:i:s'),
        $datetimeFin->format('Y-m-d H:i:s'),
        $salle,
        $contenu,
        $id
    ]);

    $message = "Séance mise à jour avec succès !";
    // Refresh la séance
    $stmt = $conn->prepare("SELECT * FROM seance WHERE idSeance = ?");
    $stmt->execute([$id]);
    $seance = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Récupération des cours disponibles
$cours = $conn->query("SELECT idCours, nom FROM cours")->fetchAll(PDO::FETCH_ASSOC);

// Préparer les champs initiaux
$datetimeDebut = new DateTime($seance['datetimeDebut']);
$datetimeFin = new DateTime($seance['datetimeFin']);
$duree = $datetimeDebut->diff($datetimeFin)->h * 60 + $datetimeDebut->diff($datetimeFin)->i;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une séance</title>
    <?php include("links.php"); ?>
</head>
<body>
    <?php include("navbar.php"); ?>
    <div class="main-content">
        <div class="card">
            <h2 class="mb-4">Modifier la séance</h2>

            <?php if (!empty($message)) echo "<div class='alert alert-success'>$message</div>"; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Cours :</label>
                    <select name="idCours" class="form-select" required>
                        <?php foreach ($cours as $coursItem): ?>
                            <option value="<?= $coursItem['idCours'] ?>" <?= ($coursItem['idCours'] == $seance['idCours']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($coursItem['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date :</label>
                    <input type="date" name="date" class="form-control" value="<?= $datetimeDebut->format('Y-m-d') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Heure de début :</label>
                    <input type="time" name="heure" class="form-control" value="<?= $datetimeDebut->format('H:i') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Durée (minutes) :</label>
                    <input type="number" name="duree" class="form-control" value="<?= $duree ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Salle :</label>
                    <input type="text" name="salle" class="form-control" value="<?= htmlspecialchars($seance['salle'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Contenu :</label>
                    <textarea name="contenu" class="form-control" rows="4"><?= htmlspecialchars($seance['contenu']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </form>
        </div>
    </div>
</body>
</html>