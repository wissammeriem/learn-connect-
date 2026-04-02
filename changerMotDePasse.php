<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Récupération des champs du formulaire
$ancien_mdp = $_POST['ancien_mdp'] ?? '';
$nouveau_mdp = $_POST['nouveau_mdp'] ?? '';
$confirmer_mdp = $_POST['confirmer_mdp'] ?? '';

// Vérification des champs
if (empty($ancien_mdp) || empty($nouveau_mdp) || empty($confirmer_mdp)) {
    header("Location: monProfil.php?error=empty");
    exit();
}
if ($nouveau_mdp !== $confirmer_mdp) {
    header("Location: monProfil.php?error=confirm");
    exit();
}

// Détermination de la table et des champs selon le rôle
switch ($user_role) {
    case 'eleves':
        $table = 'eleves';
        $id_field = 'idEleves';
        $password_field = 'password';
        break;
    case 'profs':
        $table = 'profs';
        $id_field = 'idProf';
        $password_field = 'password';
        break;
    case 'admin':
        $table = 'admin';
        $id_field = 'idAdmin';
        $password_field = 'password';
        break;
    case 'tuteurs':
        $table = 'tuteurs';
        $id_field = 'idTuteur';
        $password_field = 'password';
        break;
    default:
        header("Location: monProfil.php?error=role");
        exit();
}

// Récupérer le mot de passe actuel
$stmt = $conn->prepare("SELECT $password_field FROM $table WHERE $id_field = :id");
$stmt->execute(['id' => $user_id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: monProfil.php?error=notfound");
    exit();
}

// Vérifier l'ancien mot de passe
if (!password_verify($ancien_mdp, $user[$password_field])) {
    header("Location: monProfil.php?error=wrongold");
    exit();
}

// Hasher le nouveau mot de passe
$new_hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);

// Mettre à jour le mot de passe
$stmt = $conn->prepare("UPDATE $table SET $password_field = :newpass WHERE $id_field = :id");
$stmt->execute([
    'newpass' => $new_hash,
    'id' => $user_id
]);

header("Location: monProfil.php?success=1");
exit();