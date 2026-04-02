<?php
require 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'eleves') {
    http_response_code(403);
    exit();
}

if (!isset($_GET['idQcm'])) {
    http_response_code(400);
    exit();
}
$idQcm = intval($_GET['idQcm']);
$user_id = $_SESSION['user_id'];

// Récupérer les infos du QCM
$conn = getDatabaseConnection();
$query = "SELECT * FROM qcm WHERE idQcm = :idQcm";
$stmt = $conn->prepare($query);
$stmt->execute(['idQcm' => $idQcm]);
$qcm = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$qcm) {
    http_response_code(404);
    exit();
}

$idCours = $qcm['idCours'];
$coef = $qcm['coef'];
$libelleQcm = $qcm['libelleQcm'];

// Remplacer ou insérer la note à 0
$query = "UPDATE notes SET note = 0, coef = :coef WHERE idEleve = :idEleve AND idCours = :idCours AND libelle = :libelle";
$stmt = $conn->prepare($query);
$stmt->execute([
    'coef' => $coef,
    'idEleve' => $user_id,
    'idCours' => $idCours,
    'libelle' => "QCM : " . $libelleQcm
]);

if ($stmt->rowCount() === 0) {
    $query = "INSERT INTO notes (note, idEleve, idCours, coef, libelle)
              VALUES (0, :idEleve, :idCours, :coef, :libelle)";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'idEleve' => $user_id,
        'idCours' => $idCours,
        'coef' => $coef,
        'libelle' => "QCM : " . $libelleQcm
    ]);
}

http_response_code(200);
exit();