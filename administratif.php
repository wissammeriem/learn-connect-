<?php
require 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Récupérer l'ID de l'élève supervisé si tuteur
if ($user_role === 'tuteur' || $user_role === 'tuteurs') {
    $stmt = $conn->prepare("SELECT idEleve FROM tuteurs WHERE idTuteur = ?");
    $stmt->execute([$user_id]);
    $eleve_id = $stmt->fetchColumn();
}

// Récupérer les absences
if ($user_role === 'eleves') {
    $absences_query = "
        SELECT absences.*, seance.datetimeDebut, profs.nom AS prof_nom, profs.prenom AS prof_prenom
        FROM absences
        JOIN seance ON absences.idSeance = seance.idSeance
        JOIN cours ON seance.idCours = cours.idCours
        JOIN profs ON cours.idProf = profs.idProf
        WHERE absences.idEleve = :user_id";
    $absences_stmt = $conn->prepare($absences_query);
    $absences_stmt->execute(['user_id' => $user_id]);
} elseif ($user_role === 'tuteur' || $user_role === 'tuteurs') {
    $absences_query = "
        SELECT absences.*, seance.datetimeDebut, profs.nom AS prof_nom, profs.prenom AS prof_prenom
        FROM absences
        JOIN seance ON absences.idSeance = seance.idSeance
        JOIN cours ON seance.idCours = cours.idCours
        JOIN profs ON cours.idProf = profs.idProf
        WHERE absences.idEleve = :eleve_id";
    $absences_stmt = $conn->prepare($absences_query);
    $absences_stmt->execute(['eleve_id' => $eleve_id]);
} elseif ($user_role === 'profs') {
    $absences_query = "
        SELECT absences.*, eleves.nom AS eleve_nom, eleves.prenom AS eleve_prenom, seance.datetimeDebut
        FROM absences
        JOIN eleves ON absences.idEleve = eleves.idEleves
        JOIN seance ON absences.idSeance = seance.idSeance
        JOIN cours ON seance.idCours = cours.idCours
        WHERE cours.idProf = :user_id";
    $absences_stmt = $conn->prepare($absences_query);
    $absences_stmt->execute(['user_id' => $user_id]);
} elseif ($user_role === 'admin') {
    $absences_query = "
        SELECT absences.*, eleves.nom AS eleve_nom, eleves.prenom AS eleve_prenom, seance.datetimeDebut
        FROM absences
        JOIN eleves ON absences.idEleve = eleves.idEleves
        JOIN seance ON absences.idSeance = seance.idSeance";
    $absences_stmt = $conn->prepare($absences_query);
    $absences_stmt->execute();
}
$absences = $absences_stmt->fetchAll();

// Récupérer les retards
if ($user_role === 'eleves') {
    $retards_query = "
        SELECT retards.*, seance.datetimeDebut, profs.nom AS prof_nom, profs.prenom AS prof_prenom
        FROM retards
        JOIN seance ON retards.idSeance = seance.idSeance
        JOIN cours ON seance.idCours = cours.idCours
        JOIN profs ON cours.idProf = profs.idProf
        WHERE retards.idEleve = :user_id";
    $retards_stmt = $conn->prepare($retards_query);
    $retards_stmt->execute(['user_id' => $user_id]);
} elseif ($user_role === 'tuteur' || $user_role === 'tuteurs') {
    $retards_query = "
        SELECT retards.*, seance.datetimeDebut, profs.nom AS prof_nom, profs.prenom AS prof_prenom
        FROM retards
        JOIN seance ON retards.idSeance = seance.idSeance
        JOIN cours ON seance.idCours = cours.idCours
        JOIN profs ON cours.idProf = profs.idProf
        WHERE retards.idEleve = :eleve_id";
    $retards_stmt = $conn->prepare($retards_query);
    $retards_stmt->execute(['eleve_id' => $eleve_id]);
} elseif ($user_role === 'profs') {
    $retards_query = "
        SELECT retards.*, eleves.nom AS eleve_nom, eleves.prenom AS eleve_prenom, seance.datetimeDebut
        FROM retards
        JOIN eleves ON retards.idEleve = eleves.idEleves
        JOIN seance ON retards.idSeance = seance.idSeance
        JOIN cours ON seance.idCours = cours.idCours
        WHERE cours.idProf = :user_id";
    $retards_stmt = $conn->prepare($retards_query);
    $retards_stmt->execute(['user_id' => $user_id]);
} elseif ($user_role === 'admin') {
    $retards_query = "
        SELECT retards.*, eleves.nom AS eleve_nom, eleves.prenom AS eleve_prenom, seance.datetimeDebut
        FROM retards
        JOIN eleves ON retards.idEleve = eleves.idEleves
        JOIN seance ON retards.idSeance = seance.idSeance";
    $retards_stmt = $conn->prepare($retards_query);
    $retards_stmt->execute();
}
$retards = $retards_stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administratif</title>
    <?php include("links.php"); ?>
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="main-content">
    <div class="container mt-5">
    <div class="hero-section">
    <h1>Page Administrative</h1>
    </div>
    

<!-- Absences et retards pour les élèves -->
<?php if ($user_role === 'eleves'): ?>
    <h2>Mes Absences</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Séance</th>
                <th>Professeur</th>
                <th>Justifiée</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($absences as $absence): ?>
                <tr>
                    <td>Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($absence['datetimeDebut']))); ?></td>
                    <td><?= htmlspecialchars($absence['prof_prenom'] . ' ' . $absence['prof_nom']); ?></td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT accepte FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'absence' LIMIT 1";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $absence['idEleve'],
                            'idSeance' => $absence['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        echo ($justification && intval($justification['accepte']) === 1) ? 'Oui' : 'Non';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="card">
        <h2>Justifier une absence</h2>
        <form action="uploadJustification.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="type" value="absence">
            <div class="mb-3">
                <label for="absence_seance_id" class="form-label">Sélectionnez une absence</label>
                <select name="idSeance" id="absence_seance_id" class="form-select" required>
                    <?php foreach ($absences as $absence): ?>
                        <?php
                        // Vérifier si déjà justifiée
                        $justification_query = "
                            SELECT accepte FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'absence' LIMIT 1";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $absence['idEleve'],
                            'idSeance' => $absence['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        if (!$justification || intval($justification['accepte']) !== 1):
                        ?>
                            <option value="<?= $absence['idSeance']; ?>">
                                Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($absence['datetimeDebut']))); ?> avec 
                                <?= htmlspecialchars($absence['prof_prenom'] . ' ' . $absence['prof_nom']); ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="justification" class="form-label">Document de justification</label>
                <input type="file" name="justification" id="justification" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Soumettre</button>
        </form>
    </div>

    <h2>Mes Retards</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Séance</th>
                <th>Professeur</th>
                <th>Justifié</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($retards as $retard): ?>
                <tr>
                    <td>Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($retard['datetimeDebut']))); ?></td>
                    <td><?= htmlspecialchars($retard['prof_prenom'] . ' ' . $retard['prof_nom']); ?></td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT accepte FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'retard' LIMIT 1";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $retard['idEleve'],
                            'idSeance' => $retard['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        echo ($justification && intval($justification['accepte']) === 1) ? 'Oui' : 'Non';
                        ?>
                    </td>                
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="card">
    <h2>Justifier un retard</h2>
    <form action="uploadJustification.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="type" value="retard">
        <div class="mb-3">
            <label for="retard_seance_id" class="form-label">Sélectionnez un retard</label>
            <select name="idSeance" id="retard_seance_id" class="form-select" required>
                <?php foreach ($retards as $retard): ?>
                    <?php
                    $justification_query = "
                        SELECT accepte FROM justifications 
                        WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'retard' LIMIT 1";
                    $justification_stmt = $conn->prepare($justification_query);
                    $justification_stmt->execute([
                        'idEleve' => $retard['idEleve'],
                        'idSeance' => $retard['idSeance']
                    ]);
                    $justification = $justification_stmt->fetch();
                    if (!$justification || intval($justification['accepte']) !== 1):
                    ?>
                        <option value="<?= $retard['idSeance']; ?>">
                            Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($retard['datetimeDebut']))); ?> avec 
                            <?= htmlspecialchars($retard['prof_prenom'] . ' ' . $retard['prof_nom']); ?>
                        </option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="justification_retard" class="form-label">Document de justification</label>
            <input type="file" name="justification" id="justification_retard" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Soumettre</button>
    </form>
</div>

<!-- Absences et retards pour les tuteurs -->
<?php elseif ($user_role === 'tuteur' || $user_role === 'tuteurs'): ?>
    <h2>Absences de l'élève supervisé</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Séance</th>
                <th>Professeur</th>
                <th>Justifiée</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($absences as $absence): ?>
                <tr>
                    <td>Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($absence['datetimeDebut']))); ?></td>
                    <td><?= htmlspecialchars($absence['prof_prenom'] . ' ' . $absence['prof_nom']); ?></td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT accepte FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'absence' LIMIT 1";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $absence['idEleve'],
                            'idSeance' => $absence['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        echo ($justification && intval($justification['accepte']) === 1) ? 'Oui' : 'Non';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Retards de l'élève supervisé</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Séance</th>
                <th>Professeur</th>
                <th>Justifié</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($retards as $retard): ?>
                <tr>
                    <td>Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($retard['datetimeDebut']))); ?></td>
                    <td><?= htmlspecialchars($retard['prof_prenom'] . ' ' . $retard['prof_nom']); ?></td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT accepte FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'retard' LIMIT 1";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $retard['idEleve'],
                            'idSeance' => $retard['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        echo ($justification && intval($justification['accepte']) === 1) ? 'Oui' : 'Non';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<!-- Absences et retards pour les professeurs -->
<?php elseif ($user_role === 'profs'): ?>
    <h2>Absences dans vos cours</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Élève</th>
                <th>Séance</th>
                <th>Justifiée</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($absences as $absence): ?>
                <tr>
                    <td><?= htmlspecialchars($absence['eleve_prenom'] . ' ' . $absence['eleve_nom']); ?></td>
                    <td>Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($absence['datetimeDebut']))); ?></td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT accepte FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'absence' LIMIT 1";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $absence['idEleve'],
                            'idSeance' => $absence['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        echo ($justification && intval($justification['accepte']) === 1) ? 'Oui' : 'Non';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Retards dans vos cours</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Élève</th>
                <th>Séance</th>
                <th>Justifié</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($retards as $retard): ?>
                <tr>
                    <td><?= htmlspecialchars($retard['eleve_prenom'] . ' ' . $retard['eleve_nom']); ?></td>
                    <td>Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($retard['datetimeDebut']))); ?></td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT accepte FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'retard' LIMIT 1";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $retard['idEleve'],
                            'idSeance' => $retard['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        echo ($justification && intval($justification['accepte']) === 1) ? 'Oui' : 'Non';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<!-- Absences et retards pour les administrateurs -->
<?php elseif ($user_role === 'admin'): ?>
    <h2>Absences</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Élève</th>
                <th>Séance</th>
                <th>Justifiée</th>
                <th>Justification</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($absences as $absence): ?>
                <tr>
                    <td><?= htmlspecialchars($absence['eleve_prenom'] . ' ' . $absence['eleve_nom']); ?></td>
                    <td>Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($absence['datetimeDebut']))); ?></td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT accepte FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'absence' LIMIT 1";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $absence['idEleve'],
                            'idSeance' => $absence['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        echo ($justification && intval($justification['accepte']) === 1) ? 'Oui' : 'Non';
                        ?>
                    </td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT * FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'absence'";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $absence['idEleve'],
                            'idSeance' => $absence['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        ?>
                        <?php if ($justification): ?>
                            <a href="uploads/<?= htmlspecialchars($justification['docPath']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">Voir le document</a>
                            <a href="validerJustification.php?id=<?= $justification['idJustification']; ?>" class="btn btn-success btn-sm">Valider</a>
                            <a href="rejeterJustification.php?id=<?= $justification['idJustification']; ?>" class="btn btn-danger btn-sm">Rejeter</a>
                        <?php else: ?>
                            <span class="text-muted">Aucune</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Retards</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Élève</th>
                <th>Séance</th>
                <th>Justifié</th>
                <th>Justification</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($retards as $retard): ?>
                <tr>
                    <td><?= htmlspecialchars($retard['eleve_prenom'] . ' ' . $retard['eleve_nom']); ?></td>
                    <td>Séance du <?= htmlspecialchars(date('d/m/Y H:i', strtotime($retard['datetimeDebut']))); ?></td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT accepte FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'retard' LIMIT 1";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $retard['idEleve'],
                            'idSeance' => $retard['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        echo ($justification && intval($justification['accepte']) === 1) ? 'Oui' : 'Non';
                        ?>
                    </td>
                    <td>
                        <?php
                        $justification_query = "
                            SELECT * FROM justifications 
                            WHERE idEleve = :idEleve AND idSeance = :idSeance AND type = 'retard'";
                        $justification_stmt = $conn->prepare($justification_query);
                        $justification_stmt->execute([
                            'idEleve' => $retard['idEleve'],
                            'idSeance' => $retard['idSeance']
                        ]);
                        $justification = $justification_stmt->fetch();
                        ?>
                        <?php if ($justification): ?>
                            <a href="uploads/<?= htmlspecialchars($justification['docPath']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">Voir le document</a>
                            <a href="validerJustification.php?id=<?= $justification['idJustification']; ?>" class="btn btn-success btn-sm">Valider</a>
                            <a href="rejeterJustification.php?id=<?= $justification['idJustification']; ?>" class="btn btn-danger btn-sm">Rejeter</a>
                        <?php else: ?>
                            <span class="text-muted">Aucune</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
    </div>
</div>
</div>
</body>
</html>