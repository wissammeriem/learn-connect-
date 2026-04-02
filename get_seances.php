<?php
require_once 'config.php';

$where = [];
$params = [];

// Récupérer le rôle et l'id utilisateur
$role = $_GET['role'] ?? '';
$user_id = $_GET['user_id'] ?? '';

// Filtres admin (GET)
if ($role === 'admin') {
    if (!empty($_GET['niveau'])) {
        $where[] = 'cours.niveau = :niveau';
        $params['niveau'] = $_GET['niveau'];
    }
    if (!empty($_GET['groupe'])) {
        $where[] = 'cours.groupe = :groupe';
        $params['groupe'] = $_GET['groupe'];
    }
    if (!empty($_GET['idProf'])) {
        $where[] = 'cours.idProf = :idProf';
        $params['idProf'] = $_GET['idProf'];
    }
} elseif ($role === 'profs') {
    // Un prof ne voit que ses cours
    $where[] = 'cours.idProf = :idProf';
    $params['idProf'] = $user_id;
} elseif ($role === 'eleves') {
    // Un élève ne voit que ses cours (niveau/groupe)
    $stmt = $conn->prepare("SELECT niveau, groupe FROM eleves WHERE idEleves = :id");
    $stmt->execute(['id' => $user_id]);
    $eleve = $stmt->fetch();
    if ($eleve) {
        $where[] = 'cours.niveau = :niveau';
        $where[] = 'cours.groupe = :groupe';
        $params['niveau'] = $eleve['niveau'];
        $params['groupe'] = $eleve['groupe'];
    }
} elseif ($role === 'tuteurs') {
    // Un tuteur ne voit que les cours de l'élève supervisé
    $stmt = $conn->prepare("SELECT idEleve FROM tuteurs WHERE idTuteur = :id");
    $stmt->execute(['id' => $user_id]);
    $tuteur = $stmt->fetch();
    if ($tuteur) {
        $stmt2 = $conn->prepare("SELECT niveau, groupe FROM eleves WHERE idEleves = :id");
        $stmt2->execute(['id' => $tuteur['idEleve']]);
        $eleve = $stmt2->fetch();
        if ($eleve) {
            $where[] = 'cours.niveau = :niveau';
            $where[] = 'cours.groupe = :groupe';
            $params['niveau'] = $eleve['niveau'];
            $params['groupe'] = $eleve['groupe'];
        }
    }
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT seance.idSeance, seance.datetimeDebut, seance.datetimeFin, seance.contenu, 
               cours.nom AS titre, cours.idCours
        FROM seance
        JOIN cours ON seance.idCours = cours.idCours
        $whereSql
        ORDER BY seance.datetimeDebut";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$seances = $stmt->fetchAll();

$events = [];
foreach ($seances as $s) {
    $events[] = [
        'id' => $s['idSeance'],
        'title' => $s['titre'],
        'start' => $s['datetimeDebut'],
        'end' => $s['datetimeFin'],
        'description' => $s['contenu']
    ];
}

header('Content-Type: application/json');
echo json_encode($events);