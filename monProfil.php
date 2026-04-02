<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Récupération des infos selon le rôle
switch ($user_role) {
    case 'eleves':
        $stmt = $conn->prepare("SELECT nom, prenom, mail, niveau, groupe FROM eleves WHERE idEleves = :id");
        $stmt->execute(['id' => $user_id]);
        $user = $stmt->fetch();
        break;
    case 'profs':
        $stmt = $conn->prepare("SELECT nom, prenom, mail, discipline FROM profs WHERE idProf = :id");
        $stmt->execute(['id' => $user_id]);
        $user = $stmt->fetch();
        break;
    case 'admin':
        $stmt = $conn->prepare("SELECT nom, mail FROM admin WHERE idAdmin = :id");
        $stmt->execute(['id' => $user_id]);
        $user = $stmt->fetch();
        break;
    case 'tuteurs':
        $stmt = $conn->prepare("SELECT nom, prenom, mail, idEleve FROM tuteurs WHERE idTuteur = :id");
        $stmt->execute(['id' => $user_id]);
        $user = $stmt->fetch();
        // Récupérer le nom de l'élève supervisé
        if ($user && $user['idEleve']) {
            $stmt2 = $conn->prepare("SELECT nom, prenom FROM eleves WHERE idEleves = :id");
            $stmt2->execute(['id' => $user['idEleve']]);
            $eleve = $stmt2->fetch();
            $user['eleve_supervise'] = $eleve ? $eleve['prenom'] . ' ' . $eleve['nom'] : '';
        }
        break;
    default:
        $user = [];
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil</title>
    <?php include("links.php") ?>
</head>
<body>
    <?php include ("navbar.php") ?>

<div class="main-content">
   <div class="container mt-5">
    <div class="hero-section">
        <h1>Mon Profil</h1>
    </div>

    <div class="mb-4">
        <a href="documentsAdministratifs.php" class="btn btn-outline-primary me-2">
            <i class="bi bi-folder"></i> Documents administratifs
        </a>
        <a href="administratif.php" class="btn btn-outline-primary me-2">
            <i class="bi bi-clipboard-data"></i> Absences & Retards
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h4 class="card-title">Mes informations</h4>
            <ul class="list-group list-group-flush">
                <?php if ($user_role === 'eleves'): ?>
                    <li class="list-group-item"><strong>Nom :</strong> <?= htmlspecialchars($user['nom']); ?></li>
                    <li class="list-group-item"><strong>Prénom :</strong> <?= htmlspecialchars($user['prenom']); ?></li>
                    <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($user['mail']); ?></li>
                    <li class="list-group-item"><strong>Niveau :</strong> <?= htmlspecialchars($user['niveau']); ?></li>
                    <li class="list-group-item"><strong>Groupe :</strong> <?= htmlspecialchars($user['groupe']); ?></li>
                <?php elseif ($user_role === 'profs'): ?>
                    <li class="list-group-item"><strong>Nom :</strong> <?= htmlspecialchars($user['nom']); ?></li>
                    <li class="list-group-item"><strong>Prénom :</strong> <?= htmlspecialchars($user['prenom']); ?></li>
                    <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($user['mail']); ?></li>
                    <li class="list-group-item"><strong>Discipline :</strong> <?= htmlspecialchars($user['discipline']); ?></li>
                <?php elseif ($user_role === 'admin'): ?>
                    <li class="list-group-item"><strong>Nom :</strong> <?= htmlspecialchars($user['nom']); ?></li>
                    <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($user['mail']); ?></li>
                <?php elseif ($user_role === 'tuteurs'): ?>
                    <li class="list-group-item"><strong>Nom :</strong> <?= htmlspecialchars($user['nom']); ?></li>
                    <li class="list-group-item"><strong>Prénom :</strong> <?= htmlspecialchars($user['prenom']); ?></li>
                    <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($user['mail']); ?></li>
                    <li class="list-group-item"><strong>Élève supervisé :</strong> <?= isset($user['eleve_supervise']) ? htmlspecialchars($user['eleve_supervise']) : 'Non renseigné'; ?></li>
                <?php endif; ?>
                <li class="list-group-item"><strong>Rôle :</strong> <?= htmlspecialchars($user_role); ?></li>
            </ul>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Changer mon mot de passe</h4>
            <form action="changerMotDePasse.php" method="POST">
                <div class="mb-3">
                    <label for="ancien_mdp" class="form-label">Ancien mot de passe</label>
                    <input type="password" name="ancien_mdp" id="ancien_mdp" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="nouveau_mdp" class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="nouveau_mdp" id="nouveau_mdp" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="confirmer_mdp" class="form-label">Confirmer le nouveau mot de passe</label>
                    <input type="password" name="confirmer_mdp" id="confirmer_mdp" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
            </form>
        </div>
    </div>
   </div>
</div>
</body>
</html>