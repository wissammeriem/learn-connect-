<?php
require 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role']; // 'eleves', 'profs', 'admin', 'tuteurs'
$idCours = isset($_GET['idCours']) ? intval($_GET['idCours']) : 0;

// Vérifier si l'ID du message est fourni
if (!isset($_GET['id'])) {
    die("Erreur : ID du message manquant.");
}
$idMessage = intval($_GET['id']);

// Récupérer le message
$query = "
    SELECT m.*, 
           CASE 
               WHEN m.typeEnvoyeur = 'eleves' THEN CONCAT(e.nom, ' ', e.prenom)
               WHEN m.typeEnvoyeur = 'profs' THEN CONCAT(p.nom, ' ', p.prenom)
               WHEN m.typeEnvoyeur = 'admin' THEN a.nom
               WHEN m.typeEnvoyeur = 'tuteurs' THEN CONCAT(t.nom, ' ', t.prenom)
           END AS envoyeur_nom,
           CASE 
               WHEN m.typeEnvoyeur = 'eleves' THEN e.mail
               WHEN m.typeEnvoyeur = 'profs' THEN p.mail
               WHEN m.typeEnvoyeur = 'admin' THEN a.mail
               WHEN m.typeEnvoyeur = 'tuteurs' THEN t.mail
           END AS envoyeur_email
    FROM messages m
    LEFT JOIN eleves e ON m.typeEnvoyeur = 'eleves' AND m.idEnvoyeur = e.idEleves
    LEFT JOIN profs p ON m.typeEnvoyeur = 'profs' AND m.idEnvoyeur = p.idProf
    LEFT JOIN admin a ON m.typeEnvoyeur = 'admin' AND m.idEnvoyeur = a.idAdmin
    LEFT JOIN tuteurs t ON m.typeEnvoyeur = 'tuteurs' AND m.idEnvoyeur = t.idTuteur
    WHERE m.idMessage = :idMessage AND m.idDestinataire = :user_id AND m.typeDestinataire = :user_role";
$stmt = $conn->prepare($query);
$stmt->execute(['idMessage' => $idMessage, 'user_id' => $user_id, 'user_role' => $user_role]);
$message = $stmt->fetch();

if (!$message) {
    die("Erreur : Message introuvable ou accès non autorisé.");
}

// Marquer le message comme lu
$stmt = $conn->prepare("UPDATE messages SET lu = 1 WHERE idMessage = :idMessage");
$stmt->execute(['idMessage' => $idMessage]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voir Message</title>
    <?php include("links.php"); ?>
</head>
<body>
    <?php include("navbar.php"); ?>
    <div class="main-content">

    <div class="container mt-5">
        <h2>Message</h2>
        <p><strong>De :</strong> <?= htmlspecialchars($message['envoyeur_nom']); ?></p>
        <p><strong>Date :</strong> <?= htmlspecialchars($message['dateEnvoi']); ?></p>
        <p><strong>Message :</strong></p>
        <p><?= nl2br(htmlspecialchars($message['contenu'])); ?></p>
        <hr>
        <a href="nouveauMessage.php?email=<?= urlencode($message['envoyeur_email']); ?>" class="btn btn-primary">Répondre</a>
        
        <?php if ($idCours > 0): ?>
        <a href="cours.php?id=<?= $idCours; ?>&onglet=messagerie" class="btn btn-secondary">Retour</a>
        <?php else: ?>
            <a href="messagerie.php" class="btn btn-secondary">Retour</a>
        <?php endif; ?>
    </div>
    </div>
</body>
</html>