<?php
require_once 'config.php';

// Vérifier si l'utilisateur est connecté et a le rôle d'administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}

try {
    $admins = $conn->query("SELECT idAdmin, nom, prenom, mail FROM admin ORDER BY nom, prenom")->fetchAll(PDO::FETCH_ASSOC);
    $profs = $conn->query("SELECT idProf, nom, prenom, mail, discipline FROM profs ORDER BY nom, prenom")->fetchAll(PDO::FETCH_ASSOC);
    $eleves = $conn->query("SELECT idEleves, nom, prenom, mail, niveau, groupe FROM eleves ORDER BY nom, prenom")->fetchAll(PDO::FETCH_ASSOC);
    $tuteurs = $conn->query("
        SELECT t.idTuteur, t.nom AS nomTuteur, t.prenom AS prenomTuteur, t.mail, 
                CONCAT(e.nom, ' ', e.prenom) AS eleveSupervise
        FROM tuteurs t
        JOIN eleves e ON t.idEleve = e.idEleves
        ORDER BY t.nom, t.prenom
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

function afficherTableauUtilisateurs($titre, $donnees, $colonnes, $role) {
    echo "<div class='card'><h2>$titre</h2>";
    if (empty($donnees)) {
        echo "<div class='alert alert-info'>Aucun $titre trouvé.</div></div>";
        return;
    }
    echo "<table><thead><tr>";
    foreach ($colonnes as $col) {
        echo "<th>$col</th>";
    }
    echo "<th>Actions</th></tr></thead><tbody>";
    foreach ($donnees as $utilisateur) {
        echo "<tr>";
        foreach ($utilisateur as $key => $val) {
            // Ignorer les colonnes d'ID sauf pour les actions
            if (strpos($key, 'id') === 0) continue;
            echo "<td>" . htmlspecialchars($val) . "</td>";
        }
        $idKey = array_key_first($utilisateur);
        $idVal = $utilisateur[$idKey];
        echo "<td>
                <a href='modifier_utilisateur.php?role=$role&id=$idVal' class='btn-action btn-warning'><i class='bi bi-pencil'></i></a>
                <a href='supprimer_utilisateur.php?role=$role&id=$idVal' class='btn-action btn-danger' onclick='return confirm(\"Supprimer cet utilisateur ?\")'><i class='bi bi-trash'></i></a>
              </td></tr>";
    }
    echo "</tbody></table></div>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panneau de gestion des comptes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include("navbar.php"); ?>

<div class="main-content">

     <div class="hero-section d-flex align-items-center mb-4">
        <i class="bi bi-person-gear display-3 me-3 icon-title"></i>
        <h1 class="fw-bold">Panneau de gestion des comptes</h1>
    </div>


<div class="container_1">
    <a href="ajouter_utilisateur.php" class="btn-add_1">
        <i class="bi bi-plus-circle"></i> Ajouter un utilisateur
    </a>

    <?php
    afficherTableauUtilisateurs("Administrateurs", $admins, ["Nom", "Prénom", "Email"], "admin");
    afficherTableauUtilisateurs("Professeurs", $profs, ["Nom", "Prénom", "Email", "Discipline"], "prof");
    afficherTableauUtilisateurs("Élèves", $eleves, ["Nom", "Prénom", "Email", "Niveau", "Groupe"], "eleve");
    afficherTableauUtilisateurs("Tuteurs", $tuteurs, ["Nom", "Prénom", "Email", "Élève supervisé"], "tuteur");
    ?>

</div>
</div>
</body>
</html>