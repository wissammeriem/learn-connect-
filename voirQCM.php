<?php
require 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

// Récupérer l'ID du QCM
if (!isset($_GET['id'])) {
    die("ID du QCM manquant.");
}
$idQcm = intval($_GET['id']);

// Récupérer les questions du QCM
$query = "
    SELECT q.*, q.nbrPoints
    FROM questionsqcm q
    WHERE q.idQcm = :idQcm
    ORDER BY q.idQuestion";
$stmt = $conn->prepare($query);
$stmt->execute(['idQcm' => $idQcm]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$questions) {
    die("Aucune question trouvée pour ce QCM.");
}

// Récupérer le nom du QCM
$query = "SELECT q.libelleQcm FROM qcm q WHERE q.idQcm = :idQcm";
$stmt = $conn->prepare($query);
$stmt->execute(['idQcm' => $idQcm]);
$nomQCM = $stmt->fetchColumn();
if ($nomQCM === false) {
    die("QCM introuvable.");
}

// Initialiser la session pour stocker les réponses
if (!isset($_SESSION['qcm_reponses'])) {
    $_SESSION['qcm_reponses'] = [];
}

// Déterminer la question à afficher
$qIndex = isset($_GET['q']) ? intval($_GET['q']) : 0;
$totalQuestions = count($questions);

// Traitement du POST (réponse à une question)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reponse']) && isset($_POST['questionId'])) {
    $questionId = intval($_POST['questionId']);
    $reponseId = intval($_POST['reponse']);
    $_SESSION['qcm_reponses'][$questionId] = $reponseId;

    // Passer à la question suivante
    $qIndex++;
    if ($qIndex < $totalQuestions) {
        header("Location: voirQCM.php?id=$idQcm&q=$qIndex");
        exit();
    } else {
        // Toutes les questions répondues, rediriger vers la page de résultat
        header("Location: resultatQCM.php?idQcm=$idQcm");
        exit();
    }
}

$question = $questions[$qIndex];
$questionId = $question['idQuestion'];
$questionText = htmlspecialchars($question['libelleQuestion']);
$nbrPoints = intval($question['nbrPoints'] ?? 1);

// Récupérer les réponses associées à la question
$query = "SELECT r.* FROM reponsesqcm r WHERE r.idQuestion = :idq";
$stmt = $conn->prepare($query);
$stmt->execute(['idq' => $questionId]);
$reponses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($nomQCM) ?> - QCM</title>
    <?php include("links.php"); ?>

    <script>
    function abandonQCM() {
        fetch('abandonQCM.php?idQcm=<?= $idQcm ?>', {method: 'POST'})
            .then(() => {
                alert("Vous avez quitté l'onglet du QCM. Votre note est 0/20.");
                window.location.href = "mesEvaluations.php";
            });
    }

    window.addEventListener('beforeunload', function (e) {
        e.preventDefault();
        // Chrome requires returnValue to be set
        e.returnValue = '';
    });

    // Détecte le changement de visibilité (changement d’onglet, fenêtre minimisée, etc.)
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            abandonQCM();
        }
    });
    </script>
</head>
<body class="bg-light">
<?php include("navbar.php"); ?>
<div class="main-content">
    <div class="container mt-5">
        <h1 class="text-center text-primary mb-4"><?= htmlspecialchars($nomQCM) ?></h1>
        <div class="alert alert-warning text-center mb-4" role="alert">
          ⚠️ Si vous quittez cet onglet, vous abandonnerez le QCM et votre note sera automatiquement de 0/20.
        </div>
        <form method="post" class="bg-white p-4 rounded shadow" id="qcmForm">
            <h5 class="text-dark">
                Question <?= ($qIndex + 1) ?> / <?= $totalQuestions ?> :
                <?= $questionText ?>
                <span class="badge bg-info ms-2"><?= $nbrPoints ?> point<?= $nbrPoints > 1 ? "s" : "" ?></span>
            </h5>
            <?php foreach ($reponses as $reponse): ?>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="reponse" value="<?= $reponse['idReponse'] ?>" id="reponse_<?= $reponse['idReponse'] ?>" required>
                    <label class="form-check-label" for="reponse_<?= $reponse['idReponse'] ?>">
                        <?= htmlspecialchars($reponse['libelleReponse']) ?>
                    </label>
                </div>
            <?php endforeach; ?>
            <input type="hidden" name="questionId" value="<?= $questionId ?>">
            <div class="d-flex justify-content-between mt-4">
                <?php if ($qIndex < $totalQuestions - 1): ?>
                    <button type="submit" class="btn btn-primary">Suivant</button>
                <?php else: ?>
                    <button type="submit" class="btn btn-success">Valider le QCM</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>
</body>
</html>