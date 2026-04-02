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

// Récupérer l'ID du QCM
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['idQcm'])) {
    $idQcm = intval($_GET['idQcm']);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idQcm'])) {
    $idQcm = intval($_POST['idQcm']);
} else {
    die("Erreur : ID du QCM manquant ou invalide.");
}

// Traitement du formulaire POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mise à jour des réponses existantes
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'reponse_') === 0) {
            $idReponse = intval(str_replace('reponse_', '', $key));
            $libelleReponse = trim($value);

            $query = "UPDATE reponsesqcm SET libelleReponse = :libelleReponse WHERE idReponse = :idReponse";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                'libelleReponse' => $libelleReponse,
                'idReponse' => $idReponse
            ]);
        }
    }

    // Mise à jour de la colonne `verite`
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'verite_') === 0) {
            $idQuestion = intval(str_replace('verite_', '', $key));
            $idReponseVraie = intval($value);

            $query = "UPDATE reponsesqcm SET verite = 0 WHERE idQuestion = :idQuestion";
            $stmt = $conn->prepare($query);
            $stmt->execute(['idQuestion' => $idQuestion]);

            $query = "UPDATE reponsesqcm SET verite = 1 WHERE idReponse = :idReponse";
            $stmt = $conn->prepare($query);
            $stmt->execute(['idReponse' => $idReponseVraie]);
        }
    }

    // Mise à jour du nombre de points des questions
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'points_') === 0) {
            $idQuestion = intval(str_replace('points_', '', $key));
            $nbrPoints = intval($value);

            $query = "UPDATE questionsqcm SET nbrPoints = :nbrPoints WHERE idQuestion = :idQuestion";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                'nbrPoints' => $nbrPoints,
                'idQuestion' => $idQuestion
            ]);
        }
    }

    // Mise à jour du libellé des questions
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'question_') === 0 && strpos($key, 'nouvelleQuestion') === false) {
            $idQuestion = intval(str_replace('question_', '', $key));
            $libelleQuestion = trim($value);

            $query = "UPDATE questionsqcm SET libelleQuestion = :libelleQuestion WHERE idQuestion = :idQuestion";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                'libelleQuestion' => $libelleQuestion,
                'idQuestion' => $idQuestion
            ]);
        }
    }

    // Ajout de nouvelles réponses
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'nouvelleReponse_') === 0 && !empty(trim($value))) {
            $idQuestion = intval(str_replace('nouvelleReponse_', '', $key));
            $libelleReponse = trim($value);

            $query = "INSERT INTO reponsesqcm (idQuestion, libelleReponse) VALUES (:idQuestion, :libelleReponse)";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                'idQuestion' => $idQuestion,
                'libelleReponse' => $libelleReponse
            ]);
        }
    }

    // Ajout d'une nouvelle question
    if (isset($_POST['ajouterQuestion']) && !empty(trim($_POST['nouvelleQuestion']))) {
        $nouvelleQuestion = trim($_POST['nouvelleQuestion']);
        $nbrPoints = isset($_POST['nouveauxPoints']) ? intval($_POST['nouveauxPoints']) : 1;

        $query = "INSERT INTO questionsqcm (idQcm, libelleQuestion, nbrPoints) VALUES (:idQcm, :libelleQuestion, :nbrPoints)";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            'idQcm' => $idQcm,
            'libelleQuestion' => $nouvelleQuestion,
            'nbrPoints' => $nbrPoints
        ]);
    }

    // Mise à jour du libellé et du coefficient du QCM
    if (isset($_POST['changerLibelle'])) {
        $libelleQcm = trim($_POST['libelleQcm']);
        $coefQcm = floatval($_POST['coefQcm']);

        $query = "UPDATE qcm SET libelleQcm = :libelleQcm, coef = :coef WHERE idQcm = :idQcm";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            'libelleQcm' => $libelleQcm,
            'coef' => $coefQcm,
            'idQcm' => $idQcm
        ]);
    }

    // Redirection pour éviter la soumission multiple
    header("Location: modifierQCM.php?idQcm=" . $idQcm);
    exit();
}

// Requête pour récupérer les données du QCM
$query = "
    SELECT 
        qcm.libelleQcm, 
        qcm.coef,
        questionsqcm.idQuestion, 
        questionsqcm.libelleQuestion, 
        questionsqcm.nbrPoints,
        reponsesqcm.idReponse, 
        reponsesqcm.libelleReponse, 
        reponsesqcm.verite
    FROM qcm
    LEFT JOIN questionsqcm ON qcm.idQcm = questionsqcm.idQcm
    LEFT JOIN reponsesqcm ON questionsqcm.idQuestion = reponsesqcm.idQuestion
    WHERE qcm.idQcm = :idQcm
    ORDER BY questionsqcm.idQuestion, reponsesqcm.idReponse";
$stmt = $conn->prepare($query);
$stmt->execute(['idQcm' => $idQcm]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Vérifier si des données ont été trouvées
if (empty($rows)) {
    die("Erreur : Aucun QCM trouvé avec cet ID.");
}

// Organiser les données pour les questions et réponses
$elements = [];
foreach ($rows as $row) {
    $idQuestion = $row['idQuestion'];
    if (!isset($elements[$idQuestion])) {
        $elements[$idQuestion] = [
            'idQuestion' => $idQuestion,
            'libelleQuestion' => $row['libelleQuestion'],
            'nbrPoints' => $row['nbrPoints'],
            'reponses' => []
        ];
    }
    if (!empty($row['idReponse'])) {
        $elements[$idQuestion]['reponses'][] = [
            'idReponse' => $row['idReponse'],
            'libelleReponse' => $row['libelleReponse'],
            'verite' => $row['verite']
        ];
    }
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
        <h1>Modification du QCM</h1>
        <form action="modifierQCM.php" method="POST">
            <input type="hidden" name="idQcm" value="<?= $idQcm; ?>">
            <div class="mb-3">
                <label for="libelleQcm" class="form-label">Libellé du QCM</label>
                <input type="text" name="libelleQcm" id="libelleQcm" class="form-control" 
                       value="<?= htmlspecialchars($rows[0]['libelleQcm']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="coefQcm" class="form-label">Coefficient du QCM</label>
                <input type="number" name="coefQcm" id="coefQcm" class="form-control" 
                       value='<?= htmlspecialchars($rows[0]['coef']); ?>' step="0.01" min="0" required>
            </div>
            <button type="submit" class="btn btn-primary" name="changerLibelle">Modifier</button> 
        </form>
        <h2>Questions</h2>
        <?php $i = 1; ?>
        <form action="modifierQCM.php" method="POST">
            <input type="hidden" name="idQcm" value="<?= $idQcm; ?>">
            <?php foreach ($elements as $element): ?>
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <label for="question_<?= $element['idQuestion']; ?>" class="form-label">Question <?= $i; ?></label>
                            <input type="text" name="question_<?= $element['idQuestion']; ?>" id="question_<?= $element['idQuestion']; ?>" class="form-control" value="<?= htmlspecialchars($element['libelleQuestion']); ?>" required>
                        </div>
                        <div class="ms-3">
                            <label for="points_<?= $element['idQuestion']; ?>" class="form-label">Points</label>
                            <input type="number" name="points_<?= $element['idQuestion']; ?>" id="points_<?= $element['idQuestion']; ?>" class="form-control" value="<?= htmlspecialchars($element['nbrPoints'] ?? 1); ?>" min="1" required style="width:80px;">
                        </div>
                        <a href="supprimerQuestionQCM.php?idQcm=<?=$idQcm?>&idQuestion=<?= $element['idQuestion']; ?>" class="btn btn-danger btn-sm">X</a>
                    </div>
                    <div class="card-body">
                        <h5>Réponses</h5>
                        <ul class="list-group">
                            <?php foreach ($element['reponses'] as $reponse): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <input type="text" name="reponse_<?= $reponse['idReponse']; ?>" class="form-control me-3" value="<?= htmlspecialchars($reponse['libelleReponse']); ?>" required>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="verite_<?= $element['idQuestion']; ?>" id="verite_<?= $reponse['idReponse']; ?>" value="<?= $reponse['idReponse']; ?>" <?= $reponse['verite'] ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="verite_<?= $reponse['idReponse']; ?>">Vrai</label>
                                        </div>
                                    </div>
                                    <a href="supprimerReponseQCM.php?idQcm=<?=$idQcm?>&idQuestion=<?= $element['idQuestion']; ?>&idReponse=<?= $reponse['idReponse']; ?>" class="btn btn-danger btn-sm">X</a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="mt-3">
                            <label for="nouvelleReponse_<?= $element['idQuestion']; ?>" class="form-label">Ajouter une réponse</label>
                            <input type="text" name="nouvelleReponse_<?= $element['idQuestion']; ?>" id="nouvelleReponse_<?= $element['idQuestion']; ?>" class="form-control">
                        </div>
                    </div>
                </div>
                <?php $i++; ?>
            <?php endforeach; ?>
            <input type="hidden" name="idQcm" value="<?= $idQcm; ?>">
            <button type="submit" class="btn btn-primary" name="modifQuestions">Enregistrer les modifications</button>
        </form> <br>
        <div class="card mt-5">
            <div class="card-header">
                <h5>Ajouter une nouvelle question</h5>
            </div>
            <div class="card-body">
                <form action="modifierQCM.php" method="POST">
                    <input type="hidden" name="idQcm" value="<?= $idQcm; ?>">
                    <div class="mb-3">
                        <label for="nouvelleQuestion" class="form-label">Nouvelle question</label>
                        <input type="text" name="nouvelleQuestion" id="nouvelleQuestion" class="form-control" placeholder="Saisissez la question" required>
                    </div>
                    <div class="mb-3">
                        <label for="nouveauxPoints" class="form-label">Points</label>
                        <input type="number" name="nouveauxPoints" id="nouveauxPoints" class="form-control" value="1" min="1" required style="width:80px;">
                    </div>
                    <button type="submit" class="btn btn-success" name="ajouterQuestion">Ajouter la question</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>