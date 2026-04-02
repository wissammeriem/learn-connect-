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

// Vérifier si l'utilisateur a le rôle d'élève
if ($user_role !== 'eleves') {
    die("Accès interdit : vous devez être un élève pour répondre à un QCM.");
}

// Récupérer l'ID du QCM depuis l'URL
if (!isset($_GET['idQcm'])) {
    die("ID du QCM manquant.");
}
$idQcm = intval($_GET['idQcm']);

// Récupérer les réponses de la session
if (!isset($_SESSION['qcm_reponses']) || !is_array($_SESSION['qcm_reponses'])) {
    die("Aucune réponse trouvée pour ce QCM.");
}
$reponses = $_SESSION['qcm_reponses'];

// Récupérer les questions du QCM avec nbrPoints
$query = "SELECT q.* FROM questionsqcm q WHERE q.idQcm = :idQcm";
$stmt = $conn->prepare($query);
$stmt->execute(['idQcm' => $idQcm]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les infos du QCM
$query = "SELECT q.* FROM qcm q WHERE q.idQcm = :idQcm";
$stmt = $conn->prepare($query);
$stmt->execute(['idQcm' => $idQcm]);
$infosQCM = $stmt->fetch(PDO::FETCH_ASSOC);

if ($infosQCM === false) {
    die("QCM introuvable.");
}

$libelleQcm = $infosQCM['libelleQcm'];
$idCours = $infosQCM['idCours'];
$coef = $infosQCM['coef'];

// Calcul du score
$score = 0;
$totalPoints = 0;

foreach ($questions as $question) {
    $questionId = $question['idQuestion'];
    $nbrPoints = isset($question['nbrPoints']) ? intval($question['nbrPoints']) : 1;
    $totalPoints += $nbrPoints;

    if (isset($reponses[$questionId])) {
        $reponseId = $reponses[$questionId];

        // Vérifier si la réponse est correcte
        $query = "
        SELECT r.*
        FROM reponsesqcm r
        WHERE r.idReponse = :idReponse AND r.idQuestion = :idQuestion";
        $stmt = $conn->prepare($query);
        $stmt->execute(['idReponse' => $reponseId, 'idQuestion' => $questionId]);
        $reponse = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($reponse && $reponse['verite'] == 1) {
            $score += $nbrPoints;
        }
    }
}

// Calculer la note sur 20
$note = $totalPoints > 0 ? ($score / $totalPoints) * 20 : 0;

// Enregistrer le score dans la base de données
$query = "
    INSERT INTO notes (note, idEleve, idCours, coef, libelle)
    VALUES (:note, :idEleve, :idCours, :coef, :libelle)";
$stmt = $conn->prepare($query);
$stmt->execute([
    'note' => $note,
    'idEleve' => $user_id,
    'idCours' => $idCours,
    'coef' => $coef,
    'libelle' => "QCM : " . $libelleQcm
]);

// Nettoyer la session pour ce QCM
unset($_SESSION['qcm_reponses']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include("links.php"); ?>
    <title>Résultat QCM</title>

    
</head>
<body>
    <?php include("navbar.php"); ?>

<div class="main-content">

    <div class="container mt-5">
        <h2 class="text-center text-success">Merci d'avoir répondu au QCM !</h2>
        <h3 class="text-center">Votre score : <?= $score; ?> / <?= $totalPoints; ?> points</h3>
        <h3 class="text-center">Note : <?= number_format($note, 2); ?> / 20</h3>

        <div class="mt-5">
            <h4>Questions et réponses :</h4>
            <?php foreach ($questions as $index => $question): ?>
                <div class="mb-4">
                    <h5 class="text-dark">
                        <?= ($index + 1) . ". " . htmlspecialchars($question['libelleQuestion']); ?>
                        <span class="badge bg-info ms-2">
                            <?= intval($question['nbrPoints'] ?? 1); ?> point<?= (intval($question['nbrPoints'] ?? 1) > 1 ? "s" : ""); ?>
                        </span>
                    </h5>
                    <?php
                    // Récupérer les réponses associées à la question
                    $query = "SELECT r.* FROM reponsesqcm r WHERE r.idQuestion = :idq";
                    $stmt = $conn->prepare($query);
                    $stmt->execute(['idq' => $question['idQuestion']]);
                    $reponsesPossibles = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $questionId = $question['idQuestion'];
                    // Récupérer la réponse sélectionnée par l'élève pour cette question
                    $reponseEleve = isset($reponses[$questionId]) ? $reponses[$questionId] : null;

                    foreach ($reponsesPossibles as $reponse):
                        $isCorrect = $reponse['verite'] == 1;
                        $isSelected = ($reponseEleve == $reponse['idReponse']);

                        $class = '';
                        if ($isCorrect) {
                            $class = 'text-success';
                        } elseif ($isSelected) {
                            $class = 'text-danger';
                        }
                        ?>
                        <p class="<?= $class; ?>">
                            <?= htmlspecialchars($reponse['libelleReponse']); ?>
                            <?php if ($isCorrect && $isSelected) {?>
                                <span class="badge bg-success"> (Correct)</span>
                            <?php } elseif  (!$isCorrect && $isSelected) {?>
                                <span class="badge bg-danger"> (Incorrect)</span>
                            <?php } ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</body>
</html>