<?php

require_once 'config.php';

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}



if (isset($_GET['role'], $_GET['id'])) {
    $role = $_GET['role'];
    $id = (int)$_GET['id'];

    // Définir la table et la clé selon le rôle
    $map = [
        'admin' => ['table' => 'admin', 'key' => 'idAdmin'],
        'prof' => ['table' => 'profs', 'key' => 'idProf'],
        'eleve' => ['table' => 'eleves', 'key' => 'idEleves'],
        'tuteur' => ['table' => 'tuteurs', 'key' => 'idTuteur'],
    ];

    if (isset($map[$role])) {
        $table = $map[$role]['table'];
        $key = $map[$role]['key'];

        try {
            $stmt = $conn->prepare("DELETE FROM $table WHERE $key = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Erreur lors de la suppression : " . $e->getMessage());
        }
    }
}

header("Location: gestion_utilisateurs.php"); // Redirige après suppression
exit();
