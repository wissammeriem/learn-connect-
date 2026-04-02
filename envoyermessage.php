<?php
require("config.php");

// Vérifier si la session est démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

// Vérifier si les paramètres POST sont fournis
if (!isset($_POST['emailDestinataire']) || !isset($_POST['contenu'])) {
    die("Erreur : Paramètres manquants.");
}

// Récupérer les données du formulaire
$emailDestinataire = trim($_POST['emailDestinataire']);
$contenu = trim($_POST['contenu']);
$idCours = $_POST['idCours'];
$idEnvoyeur = $_SESSION['user_id'];
$typeEnvoyeur = $_SESSION['user_role']; // 'eleve', 'prof', 'admin', 'tuteur'

// Vérifier que les paramètres sont valides
if (empty($emailDestinataire) || empty($contenu)) {
    die("Erreur : Paramètres invalides ou message vide.");
}

try {
    // Connexion à la base de données
    $conn = getDatabaseConnection();

    // Rechercher le destinataire dans les différentes tables
    $tables = [
        'eleves' => 'idEleves',
        'profs' => 'idProf',
        'admin' => 'idAdmin',
        'tuteurs' => 'idTuteur'
    ];
    $idDestinataire = null;
    $typeDestinataire = null;

    foreach ($tables as $table => $idColumn) {
        $stmt = $conn->prepare("SELECT $idColumn AS id FROM $table WHERE mail = :email");
        $stmt->execute(['email' => $emailDestinataire]);
        $result = $stmt->fetch();

        if ($result) {
            $idDestinataire = $result['id'];
            $typeDestinataire = $table; // Supprime le "s" pour obtenir le type (ex. "eleves" -> "eleve")
            break;
        }
    }

    // Vérifier si le destinataire a été trouvé
    if (!$idDestinataire || !$typeDestinataire) {
        die("Erreur : Destinataire introuvable.");
    }

    // Insérer le message dans la base de données
    $stmt = $conn->prepare("
        INSERT INTO messages (idEnvoyeur, typeEnvoyeur, idDestinataire, typeDestinataire, contenu, dateEnvoi, idCours) 
        VALUES (:idEnvoyeur, :typeEnvoyeur, :idDestinataire, :typeDestinataire, :contenu, NOW(), :idCours)
    ");
    $stmt->execute([
        ':idEnvoyeur' => $idEnvoyeur,
        ':typeEnvoyeur' => $typeEnvoyeur,
        ':idDestinataire' => $idDestinataire,
        ':typeDestinataire' => $typeDestinataire,
        ':contenu' => $contenu,
        ':idCours' => $idCours
    ]);

    // Rediriger vers la messagerie ou le cours
    if ($idCours > 0) {
        header("Location: cours.php?id=$idCours&onglet=messagerie");
    } else {
        header("Location: messagerie.php");
    }
    exit();
} catch (PDOException $e) {
    die("Erreur lors de l'envoi du message : " . $e->getMessage());
}
?>