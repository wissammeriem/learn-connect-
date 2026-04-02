<?php
require 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role']; // 'eleves', 'profs', 'admin', 'tuteurs'

// Récupérer les messages reçus
$query = "
    SELECT m.idMessage, m.contenu, m.dateEnvoi, m.lu,
           CASE 
               WHEN m.typeEnvoyeur = 'eleves' THEN CONCAT(e.nom, ' ', e.prenom)
               WHEN m.typeEnvoyeur = 'profs' THEN CONCAT(p.nom, ' ', p.prenom)
               WHEN m.typeEnvoyeur = 'admin' THEN a.nom
               WHEN m.typeEnvoyeur = 'tuteurs' THEN CONCAT(t.nom, ' ', t.prenom)
           END AS envoyeur_nom
    FROM messages m
    LEFT JOIN eleves e ON m.typeEnvoyeur = 'eleves' AND m.idEnvoyeur = e.idEleves
    LEFT JOIN profs p ON m.typeEnvoyeur = 'profs' AND m.idEnvoyeur = p.idProf
    LEFT JOIN admin a ON m.typeEnvoyeur = 'admin' AND m.idEnvoyeur = a.idAdmin
    LEFT JOIN tuteurs t ON m.typeEnvoyeur = 'tuteurs' AND m.idEnvoyeur = t.idTuteur
    WHERE m.idDestinataire = :user_id AND m.typeDestinataire = :user_role
    ORDER BY m.dateEnvoi DESC";
$stmt = $conn->prepare($query);
$stmt->execute(['user_id' => $user_id, 'user_role' => $user_role]);
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie</title>
    <?php include("links.php"); ?>
</head>
<body>
<?php include("navbar.php"); ?>
<div class="main-content">
    <div class="container mt-5">
    <div class="hero-section">
        <h1>Messagerie</h1> 
    </div>
        <br> <br>
        <a href="nouveauMessage.php" class="btn btn-outline-primary"><i class="bi bi-pencil"> Nouveau message</i></a> <br><br>
        <?php if (empty($messages)): ?>
            <p>Aucun message reçu.</p>
        <?php else: ?>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>De</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                        <tr class="<?= $message['lu'] ? '' : 'table-primary'; ?>" onclick="window.location.href='voirMessage.php?id=<?= $message['idMessage']; ?>'">
                            <td><?= htmlspecialchars($message['envoyeur_nom']); ?></td>
                            <td><?= htmlspecialchars(substr($message['contenu'], 0, 50)) . '...'; ?></td>
                            <td><?= htmlspecialchars($message['dateEnvoi']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>


