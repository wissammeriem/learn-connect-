<?php
require_once 'config.php';
$conn = getDatabaseConnection();

$idSeance = $_GET['idSeance'] ?? 0;

$stmt = $conn->prepare("
    SELECT 
        s.idSeance,
        s.datetimeDebut,
        s.datetimeFin,
        s.salle,
        s.contenu,
        c.nom AS titre,
        c.niveau,
        c.groupe,
        p.nom AS prof_nom,
        p.prenom AS prof_prenom
    FROM seance s
    JOIN cours c ON s.idCours = c.idCours
    JOIN profs p ON c.idProf = p.idProf
    WHERE s.idSeance = ?
");
$stmt->execute([$idSeance]);
$seance = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($seance);