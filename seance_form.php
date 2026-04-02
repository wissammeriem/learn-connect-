<?php
require_once 'config.php';

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}


$idCours = '';
$salle = '';
$datetimeDebut = '';
$duree = '';
$contenu = '';

$error = '';
$success = '';

// Récupérer les cours pour le select
$cours = $conn->query("SELECT c.idCours, c.nom, c.niveau, c.groupe, p.nom AS prof_nom, p.prenom AS prof_prenom 
    FROM cours c 
    JOIN profs p ON c.idProf = p.idProf 
    ORDER BY c.nom, c.niveau, c.groupe")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idCours = intval($_POST['idCours']);
    $salle = trim($_POST['salle']);
    $datetimeDebut = $_POST['datetimeDebut'];
    $duree = intval($_POST['duree']);
    $contenu = trim($_POST['contenu']);

    if (!$idCours || !$datetimeDebut || !$duree) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } else {
        $datetimeDebutObj = new DateTime($datetimeDebut);
        $datetimeFinObj = clone $datetimeDebutObj;
        $datetimeFinObj->modify("+$duree minutes");
        $datetimeFin = $datetimeFinObj->format('Y-m-d H:i:s');

        try {
            $stmt = $conn->prepare("INSERT INTO seance (idCours, salle, datetimeDebut, datetimeFin, contenu) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$idCours, $salle, $datetimeDebutObj->format('Y-m-d H:i:s'), $datetimeFin, $contenu]);
            $success = "Séance créée avec succès.";
            // Reset form après création
            $idCours = $salle = $datetimeDebut = $duree = $contenu = '';
        } catch (PDOException $e) {
            $error = "Erreur lors de l'enregistrement : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer une séance</title>
    <?php include("links.php"); ?>
</head>
<body class="p-4">
<?php include("navbar.php"); ?>

<div class=main-content>
    <div class="hero-section">
        <h1>Créer une séance</h1>
    </div>

<div class="container">
    

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" class="mb-4">
        <div class="mb-3">
            <label for="idCours" class="form-label">Cours *</label>
            <select id="idCours" name="idCours" class="form-select" required>
                <option value="">-- Choisir un cours --</option>
                <?php foreach ($cours as $coursItem): ?>
                    <option value="<?= $coursItem['idCours'] ?>" <?= ($coursItem['idCours'] == $idCours) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($coursItem['nom']) ?> (<?= htmlspecialchars($coursItem['prof_prenom'] . ' ' . $coursItem['prof_nom']) ?>, Niveau <?= htmlspecialchars($coursItem['niveau']) ?>, Groupe <?= htmlspecialchars($coursItem['groupe']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="salle" class="form-label">Salle</label>
            <input type="text" id="salle" name="salle" class="form-control" value="<?= htmlspecialchars($salle) ?>">
        </div>

        <div class="mb-3">
            <label for="datetimeDebut" class="form-label">Date & Heure de début *</label>
            <input type="datetime-local" id="datetimeDebut" name="datetimeDebut" class="form-control" value="<?= htmlspecialchars($datetimeDebut) ?>" required>
        </div>

        <div class="mb-3">
            <label for="duree" class="form-label">Durée (minutes) *</label>
            <input type="number" id="duree" name="duree" class="form-control" value="<?= htmlspecialchars($duree) ?>" required min="1">
        </div>

        <div class="mb-3">
            <label for="contenu" class="form-label">Description</label>
            <textarea id="contenu" name="contenu" class="form-control" rows="3"><?= htmlspecialchars($contenu) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Créer
        </button>
        <a href="EdT.php" class="btn btn-secondary ms-2">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </form>
</div>
</div>

</body>
</html>