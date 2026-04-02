<?php
require("config.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();

// Vérifier si l'ID du devoir est présent
if (!isset($_GET['id'])) {
    die("ID du devoir manquant.");
}

$idDevoir = intval($_GET['id']);

// Récupérer les informations du devoir
$query = "SELECT * FROM devoir WHERE idDevoir = :idDevoir";
$stmt = $conn->prepare($query);
$stmt->execute(['idDevoir' => $idDevoir]);
$devoir = $stmt->fetch();

if (!$devoir) {
    die("Devoir introuvable.");
}

// Vérifier si l'élève a déjà rendu un fichier pour ce devoir
$query = "SELECT * FROM rendus WHERE idDevoir = :idDevoir AND idEleve = :idEleve";
$stmt = $conn->prepare($query);
$stmt->execute([
    'idDevoir' => $idDevoir,
    'idEleve' => $_SESSION['user_id']
]);
$renduExistant = $stmt->fetch(PDO::FETCH_ASSOC);

// Si le formulaire pour rendre ou remplacer un fichier est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fichierRendu'])) {
    $idEleve = $_SESSION['user_id']; // ID de l'élève connecté
    $idCours = $devoir['idCours']; // ID du cours lié au devoir

    // Vérifier si le dossier uploads/rendus existe, sinon le créer
    $uploadDir = 'uploads/rendus/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Traiter l'upload du fichier
    $fileName = basename($_FILES['fichierRendu']['name']);
    $filePath = $uploadDir . uniqid() . '_' . $fileName;

    if (move_uploaded_file($_FILES['fichierRendu']['tmp_name'], $filePath)) {
        if ($renduExistant) {
            // Supprimer l'ancien fichier
            if (file_exists($renduExistant['cheminFichier'])) {
                unlink($renduExistant['cheminFichier']);
            }

            // Mettre à jour le chemin du fichier dans la table rendus
            $query = "UPDATE rendus SET cheminFichier = :cheminFichier, dateRendu = NOW() 
                      WHERE idDevoir = :idDevoir AND idEleve = :idEleve";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                'cheminFichier' => $filePath,
                'idDevoir' => $idDevoir,
                'idEleve' => $idEleve
            ]);

            echo "<p style='color: green;'>Fichier remplacé avec succès !</p>";
        } else {
            // Insérer un nouveau rendu
            $query = "INSERT INTO rendus (idDevoir, idEleve, idCours, dateRendu, type, cheminFichier) 
                      VALUES (:idDevoir, :idEleve, :idCours, NOW(), 'document', :cheminFichier)";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                'idDevoir' => $idDevoir,
                'idEleve' => $idEleve,
                'idCours' => $idCours,
                'cheminFichier' => $filePath
            ]);

            echo "<p style='color: green;'>Fichier rendu avec succès !</p>";
        }
    } else {
        echo "<p style='color: red;'>Erreur lors de l'upload du fichier.</p>";
    }
}

// Initialiser la variable $rendus
$rendus = [];

// Si l'utilisateur est un professeur, récupérer les rendus des élèves
if ($_SESSION['user_role'] === 'profs') {
    $query = "SELECT r.*, e.nom, e.prenom
              FROM rendus r
              JOIN eleves e ON r.idEleve = e.idEleves
              WHERE r.idDevoir = :idDevoir";
    $stmt = $conn->prepare($query);
    $stmt->execute(['idDevoir' => $idDevoir]);
    $rendus = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include("links.php"); ?>
    <title><?= htmlspecialchars($devoir['titre']); ?></title>
</head>
<body>
    <?php include("navbar.php"); ?>

<div class="main-content">

    <div class="container mt-5">
    <h1><?= htmlspecialchars($devoir['titre']); ?></h1>
    <p><strong>Description :</strong> <?= htmlspecialchars($devoir['description']); ?></p>
    <p><strong>Date limite :</strong> <?= htmlspecialchars($devoir['dateMax']); ?></p>

    <!-- Vue pour les professeurs -->
    <?php if ($_SESSION['user_role'] === 'profs'): ?>
        <h2>Rendus des élèves</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Fichier</th>
                    <th>Attribuer une note /20</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rendus as $rendu): ?>
                    <tr>
                        <td><?= htmlspecialchars($rendu['nom']); ?></td>
                        <td><?= htmlspecialchars($rendu['prenom']); ?></td>
                        <td>
                            <a href="<?= htmlspecialchars($rendu['cheminFichier']); ?>" target="_blank">Télécharger</a>
                        </td>
                        <td>
                            <form action="" method="POST" style="display: inline;">
                                <input type="hidden" name="idEleve" value="<?= $rendu['idEleve']; ?>">
                                <input type="number" name="note" min="0" max="20" step="0.1" required>
                                <button type="submit" class="btn btn-primary">Attribuer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Formulaire pour rendre ou remplacer un fichier (vue élève) -->
    <?php if ($_SESSION['user_role'] === 'eleves'): ?>
        <?php if ($renduExistant): ?>
            <p style="color: blue;">Vous avez déjà rendu un fichier pour ce devoir. Vous pouvez le remplacer.</p>
        <?php endif; ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="fichierRendu" class="form-label">Rendre ou remplacer un fichier :</label>
                <input type="file" name="fichierRendu" id="fichierRendu" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    <?php endif; ?>
        </div>
</body>
</html>