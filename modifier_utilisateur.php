<?php
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: connexion.php");
    exit();
}


$allowedRoles = ['admin', 'prof', 'eleve', 'tuteur'];
if (!isset($_GET['role'], $_GET['id']) || !in_array($_GET['role'], $allowedRoles)) {
    die("Rôle ou ID manquant ou invalide.");
}

$role = $_GET['role'];
$id = intval($_GET['id']);

$error = '';
$success = '';

function getUserByRoleAndId($conn, $role, $id) {
    switch ($role) {
        case 'admin':
            $stmt = $conn->prepare("SELECT idAdmin AS id, nom, prenom, mail FROM admin WHERE idAdmin = ?");
            break;
        case 'prof':
            $stmt = $conn->prepare("SELECT idProf AS id, nom, prenom, mail, discipline FROM profs WHERE idProf = ?");
            break;
        case 'eleve':
            $stmt = $conn->prepare("SELECT idEleves AS id, nom, prenom, mail, niveau, groupe FROM eleves WHERE idEleves = ?");
            break;
        case 'tuteur':
            $stmt = $conn->prepare("SELECT idTuteur AS id, nom, prenom, mail, idEleve FROM tuteurs WHERE idTuteur = ?");
            break;
        default:
            return false;
    }
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

$user = getUserByRoleAndId($conn, $role, $id);
if (!$user) {
    die("Utilisateur non trouvé.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $mail = trim($_POST['mail']);

    if (empty($nom) || empty($prenom) || empty($mail)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } else {
        // Vérifier unicité de l'email dans toutes les tables (hors utilisateur courant)
        $tables = [
            'admin' => ['table' => 'admin', 'idField' => 'idAdmin'],
            'prof' => ['table' => 'profs', 'idField' => 'idProf'],
            'eleve' => ['table' => 'eleves', 'idField' => 'idEleves'],
            'tuteur' => ['table' => 'tuteurs', 'idField' => 'idTuteur']
        ];
        $emailExists = false;
        foreach ($tables as $r => $info) {
            $idField = $info['idField'];
            $table = $info['table'];
            $sql = "SELECT COUNT(*) FROM $table WHERE mail = ? AND $idField != ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$mail, $id]);
            if ($stmt->fetchColumn() > 0) {
                $emailExists = true;
                break;
            }
        }
        if ($emailExists) {
            $error = "Cette adresse email est déjà utilisée par un autre utilisateur.";
        } else {
            try {
                switch ($role) {
                    case 'admin':
                        $stmt = $conn->prepare("UPDATE admin SET nom = ?, prenom = ?, mail = ? WHERE idAdmin = ?");
                        $stmt->execute([$nom, $prenom, $mail, $id]);
                        break;

                    case 'prof':
                        $discipline = trim($_POST['discipline']);
                        if (empty($discipline)) {
                            $error = "Veuillez renseigner la discipline.";
                            break;
                        }
                        $stmt = $conn->prepare("UPDATE profs SET nom = ?, prenom = ?, mail = ?, discipline = ? WHERE idProf = ?");
                        $stmt->execute([$nom, $prenom, $mail, $discipline, $id]);
                        break;

                    case 'eleve':
                        $niveau = trim($_POST['niveau']);
                        $groupe = intval($_POST['groupe']);
                        if (empty($niveau) || !$groupe) {
                            $error = "Veuillez renseigner le niveau et le groupe.";
                            break;
                        }
                        $stmt = $conn->prepare("UPDATE eleves SET nom = ?, prenom = ?, mail = ?, niveau = ?, groupe = ? WHERE idEleves = ?");
                        $stmt->execute([$nom, $prenom, $mail, $niveau, $groupe, $id]);
                        break;

                    case 'tuteur':
                        $idEleve = intval($_POST['idEleve']);
                        if (!$idEleve) {
                            $error = "Veuillez renseigner l'ID de l'élève.";
                            break;
                        }
                        $stmt = $conn->prepare("UPDATE tuteurs SET nom = ?, prenom = ?, mail = ?, idEleve = ? WHERE idTuteur = ?");
                        $stmt->execute([$nom, $prenom, $mail, $idEleve, $id]);
                        break;
                    header("Location: gestion_utilisateurs.php");
                }

                if (!$error) {
                    $success = "Utilisateur mis à jour avec succès.";
                    $user = getUserByRoleAndId($conn, $role, $id);
                }
            } catch (PDOException $e) {
                $error = "Erreur lors de la mise à jour : " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Modifier un utilisateur</title>
    <?php include("links.php"); ?>
    </head>
<body>
<?php include("navbar.php"); ?>
<div class="main-content">
<div class="container mt-5">
    
    <div class="hero-section d-flex align-items-center mb-4">
        <i class="bi bi-pencil-square display-3 me-3 icon-title"></i>
        <h1 class="fw-bold">Modifier un utilisateur</h1>
    </div>

<div class="card">
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom *</label>
            <input type="text" id="nom" name="nom" class="form-control" required value="<?= htmlspecialchars($user['nom']) ?>" />
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom *</label>
            <input type="text" id="prenom" name="prenom" class="form-control" required value="<?= htmlspecialchars($user['prenom']) ?>" />
        </div>
        <div class="mb-3">
            <label for="mail" class="form-label">Email *</label>
            <input type="email" id="mail" name="mail" class="form-control" required value="<?= htmlspecialchars($user['mail']) ?>" />
        </div>

        <?php if ($role === 'prof'): ?>
            <div class="mb-3">
                <label for="discipline" class="form-label">Discipline *</label>
                <input type="text" id="discipline" name="discipline" class="form-control" required value="<?= htmlspecialchars($user['discipline']) ?>" />
            </div>
        <?php elseif ($role === 'eleve'): ?>
            <div class="mb-3">
                <label for="niveau" class="form-label">Niveau *</label>
                <input type="text" id="niveau" name="niveau" class="form-control" required value="<?= htmlspecialchars($user['niveau']) ?>" />
            </div>
            <div class="mb-3">
                <label for="groupe" class="form-label">Groupe *</label>
                <input type="number" id="groupe" name="groupe" class="form-control" required min="1" value="<?= htmlspecialchars($user['groupe']) ?>" />
            </div>
        <?php elseif ($role === 'tuteur'): ?>
            <div class="mb-3">
                <label for="idEleve" class="form-label">ID Élève *</label>
                <input type="number" id="idEleve" name="idEleve" class="form-control" required value="<?= htmlspecialchars($user['idEleve']) ?>" />
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary me-2">Modifier</button>
            <a href="gestion_utilisateurs.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
</div>
</div>

</body>
</html>