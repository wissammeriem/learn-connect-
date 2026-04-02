<?php
require("config.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Récupérer l'ID du cours depuis l'URL
if (!isset($_GET['id'])) {
    die("ID du cours manquant.");
}
$idCours = intval($_GET['id']);

// Récupérer les informations du cours
$query = "SELECT * FROM cours WHERE idCours = :idCours";
$stmt = $conn->prepare($query);
$stmt->execute(['idCours' => $idCours]);
$cours = $stmt->fetch();

if (!$cours) {
    die("Cours introuvable.");
}

// Vérifier si l'utilisateur est concerné par le cours
if ($user_role === 'eleves') {
    $query = "SELECT * FROM eleves WHERE idEleves = :user_id AND niveau = :niveau AND groupe = :groupe";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'user_id' => $user_id,
        'niveau' => $cours['niveau'],
        'groupe' => $cours['groupe']
    ]);
    $eleve = $stmt->fetch();
    if (!$eleve) {
        die("Il vous est impossible d'accéder à ce cours.");
    }
} elseif ($user_role === 'profs') {
    if ($cours['idProf'] != $user_id) {
        die("Il vous est impossible d'accéder à ce cours.");
    }
} elseif ($user_role === 'admin') {
    // L'admin a accès à tous les cours
} else {
    die("Il vous est impossible d'accéder à ce cours.");
}

// Déterminer l'onglet actif
$onglet = isset($_GET['onglet']) ? $_GET['onglet'] : 'documents';

// Récupérer le nombre de messages non lus du cours
$query = "
    SELECT COUNT(*) AS non_lus
    FROM messages
    WHERE idDestinataire = :user_id AND typeDestinataire = :user_role AND idCours = :idCours AND lu = 0";
$stmt = $conn->prepare($query);
$stmt->execute([
    'user_id' => $user_id,
    'user_role' => $user_role,
    'idCours' => $idCours
]); 
$result = $stmt->fetch();
$messages_non_lus = $result['non_lus'];

// Charger les données spécifiques à l'onglet actif

if ($onglet === 'documents') {
    if ($user_role === 'eleves') {
        $query = "SELECT * FROM doccours WHERE idCours = :idCours AND visible = 1";
    } else {
        $query = "SELECT * FROM doccours WHERE idCours = :idCours";
    }
    $stmt = $conn->prepare($query);
    $stmt->execute(['idCours' => $idCours]);
    $documents = $stmt->fetchAll();

} elseif ($onglet === 'discussion') {
    
    $query = "
        SELECT d.idMessage, d.contenu, d.dateEnvoi, 
               CASE 
                   WHEN d.typeEnvoyeur = 'eleves' THEN e.nom
                   WHEN d.typeEnvoyeur = 'profs' THEN CONCAT(p.prenom, ' ', p.nom)
                   ELSE 'Inconnu'
               END AS envoyeur
        FROM discussion d
        LEFT JOIN eleves e ON d.typeEnvoyeur = 'eleves' AND d.idEnvoyeur = e.idEleves
        LEFT JOIN profs p ON d.typeEnvoyeur = 'profs' AND d.idEnvoyeur = p.idProf
        WHERE d.idCours = :idCours
        ORDER BY d.dateEnvoi ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute(['idCours' => $idCours]);
    $messages = $stmt->fetchAll();

} elseif ($onglet === 'evaluations') {
    // Récupérer les QCM de ce cours
    $query = "SELECT * FROM qcm WHERE idCours = :idCours";
    $stmt = $conn->prepare($query);
    $stmt->execute(['idCours' => $idCours]);
    $qcm = $stmt->fetchAll();

    // Récupérer les devoirs de ce cours
    $query = "SELECT * FROM devoir WHERE idCours = :idCours ORDER BY dateMax ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute(['idCours' => $idCours]);
    $devoirs = $stmt->fetchAll();

} elseif ($onglet === 'seances') {
    // Récupérer les séances de ce cours
    $query = "SELECT * FROM seance s WHERE idCours = :idCours";
    $stmt = $conn->prepare($query);
    $stmt->execute(['idCours' => $idCours]);
    $seances = $stmt->fetchAll();

} elseif ($onglet === 'messagerie') {
    // Récupérer les messages reçus
    $query = "
    SELECT m.idMessage, m.contenu, m.dateEnvoi, m.lu, m.idCours,
           CASE 
               WHEN m.typeEnvoyeur = 'eleves' THEN CONCAT(e.nom, ' ', e.prenom)
               WHEN m.typeEnvoyeur = 'profs' THEN CONCAT(p.nom, ' ', p.prenom)
           END AS envoyeur_nom
    FROM messages m
    LEFT JOIN eleves e ON m.typeEnvoyeur = 'eleves' AND m.idEnvoyeur = e.idEleves
    LEFT JOIN profs p ON m.typeEnvoyeur = 'profs' AND m.idEnvoyeur = p.idProf
    WHERE m.idDestinataire = :user_id AND m.typeDestinataire = :user_role AND m.idCours = :idCours
    ORDER BY m.dateEnvoi DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'user_id' => $user_id,
        'user_role' => $user_role,
        'idCours' => $idCours
    ]);    
    $messages = $stmt->fetchAll();

} elseif ($onglet === 'notes') {
    // Récupérer les notes de ce cours

        $query = "SELECT cours.nom AS cours_nom, notes.libelle AS evaluation_nom, notes.coef, notes.note
        FROM notes
        JOIN eleves ON notes.idEleve = eleves.idEleves
        JOIN cours ON notes.idCours = cours.idCours
        WHERE notes.idEleve = :user_id AND cours.idCours = :idCours";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'user_id' => $user_id,
        'idCours' => $idCours
    ]);
    $listeNotes = $stmt->fetchAll();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($cours['nom']); ?></title>
    <?php include("links.php"); ?>

</head>
<body>
    <?php include("navbar.php"); ?>
<div class="main-content">

    <div class="container mt-5">
        <!-- Header du cours -->

        <div class="hero-section">
            <h1 class="fw-bold"><?= htmlspecialchars($cours['nom']); ?></h1>
        </div>
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link <?= $onglet === 'documents' ? 'active' : ''; ?>" href="cours.php?id=<?= $idCours; ?>&onglet=documents">Documents de Ressources</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $onglet === 'evaluations' ? 'active' : ''; ?>" href="cours.php?id=<?= $idCours; ?>&onglet=evaluations">Évaluations</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $onglet === 'discussion' ? 'active' : ''; ?>" href="cours.php?id=<?= $idCours; ?>&onglet=discussion">Discussion</a>
            </li>
            <li class="nav-item">
                <a class="nav-link position-relative <?= $onglet === 'messagerie' ? 'active' : ''; ?>" href="cours.php?id=<?= $idCours; ?>&onglet=messagerie">Messagerie
                <?php if ($messages_non_lus > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= $messages_non_lus; ?>
                                </span>
                            <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $onglet === 'seances' ? 'active' : ''; ?>" href="cours.php?id=<?= $idCours; ?>&onglet=seances">Séances</a>
            </li>
            <?php if ($user_role === 'eleves'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $onglet === 'notes' ? 'active' : ''; ?>" href="cours.php?id=<?= $idCours; ?>&onglet=notes">Notes</a>
                </li>
            <?php endif; ?>
        </ul>

        <!-- Contenu de l'onglet actif -->
        <div class="mt-4">


            <!-- Document de ressources -->
            <?php if ($onglet === 'documents'): ?>
                <h2>Documents de Ressources</h2>
                    <table class="table table-striped">
                        <tbody>
                            <?php foreach ($documents as $document): ?>
                            <tr>
                                <td>
                                    <a href="<?= htmlspecialchars($document['docPath']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <?= htmlspecialchars($document['nomDocCours']); ?>
                                    </a>
                                </td>
                                <?php if ($user_role === 'profs'): ?>
                                    <td>
                                        <form action="toggleDocVisibility.php" method="post" style="display:inline;">
                                            <input type="hidden" name="idDocCours" value="<?= $document['idDocCours']; ?>">
                                            <input type="hidden" name="idCours" value="<?= $idCours; ?>">
                                            <button type="submit" class="btn btn-<?= $document['visible'] ? 'success' : 'secondary' ?> btn-sm">
                                                <?= $document['visible'] ? 'Visible' : 'Caché' ?>
                                            </button>
                                        </form>
                                        <a href="supprimerDocCours.php?id=<?= $document['idDocCours']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce document ?')">
                                            <i class="bi bi-trash"></i> Supprimer
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                
                <?php if ($user_role === 'profs'): ?>
                    
                <div class="card">
                    <form action="ajouterDocCours.php" method="POST" enctype="multipart/form-data">
                    <h3>Ajouter un Document</h3>
                        <input type="hidden" name="idCours" value="<?= $idCours; ?>">
                        <div class="mb-3">
                            <label for="docPath" class="form-label">Nom du Fichier</label>
                            <input type="text" name="nomDocCours" id="nomDocCours" class="form-control" required>
                            <label for="docPath" class="form-label">Séance</label>
                            ici nous aurons un select avec les séances quand elles seront programmées
                            <label for="docPath" class="form-label">Fichier</label>
                            <input type="file" name="docFile" id="doc" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </form>
                </div>
                <?php endif; ?>


            <!-- Évaluations -->
            <?php elseif ($onglet === 'evaluations'): ?>
            <h2>Évaluations</h2>
                    
            <!-- Carrés cliquables pour QCM et Rendu -->
            <div class="d-flex justify-content-center mb-4">
                <a href="cours.php?id=<?= $idCours; ?>&onglet=evaluations&eval=qcm" class="card feature-icon mx-auto text-decoration-none" style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; font-size: 18px; background-color: #3C20B5; color: white;">
                    QCM
                </a>
                <a href="cours.php?id=<?= $idCours; ?>&onglet=evaluations&eval=rendu" class="card feature-icon mx-auto text-decoration-none" style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; font-size: 18px; background-color: #4049D8; color: white;">
                    Rendu
                </a>
            </div>
                    
            <!-- Affichage en fonction de l'option sélectionnée -->
            <?php if (isset($_GET['eval']) && $_GET['eval'] === 'qcm'): ?>
                <h3>QCM</h3>
                <div class="list-group">
                    <div class="card-header">
                        Liste des QCM
                    </div>
                    <ul class="list-group">
                        <?php foreach ($qcm as $qcmItem): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">
                                        <?php
                                        // Vérifier si l'élève a déjà une note pour ce QCM
                                        $dejaFait = false;
                                        if ($user_role === 'eleves') {
                                            $query = "SELECT COUNT(*) FROM notes WHERE idEleve = :idEleve AND idCours = :idCours AND libelle = :libelle";
                                            $stmtNote = $conn->prepare($query);
                                            $stmtNote->execute([
                                                'idEleve' => $user_id,
                                                'idCours' => $idCours,
                                                'libelle' => "QCM : " . $qcmItem['libelleQcm']
                                            ]);
                                            $dejaFait = $stmtNote->fetchColumn() > 0;
                                        }
                                                             ?>

                                        <?php if ($user_role === 'eleves' && $dejaFait): ?>
                                            <span class="text-muted"><?= htmlspecialchars($qcmItem['libelleQcm']); ?> (déjà fait)</span>
                                        <?php else: ?>
                                            <a href='voirQCM.php?id=<?= htmlspecialchars($qcmItem['idQcm']); ?>&idCours=<?= $idCours; ?>' class="text-decoration-none">
                                                <?= htmlspecialchars($qcmItem['libelleQcm']); ?>
                                            </a>
                                        <?php endif; ?>
                                    </h5>
                                </div>
                                <?php if ($user_role === 'profs'): ?>
                                    <div>
                                        <a href='modifierQCM.php?idQcm=<?= htmlspecialchars($qcmItem['idQcm']); ?>' class="btn btn-warning btn-sm">Modifier</a>
                                        <a href='supprimerQCM.php?id=<?= htmlspecialchars($qcmItem['idQcm']); ?>' class="btn btn-danger btn-sm">Supprimer</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <br><br>
                <?php if ($user_role === 'profs'): ?>
                    <h3>Ajouter un QCM</h3>
                    <form action="creationDeQCM.php" method="post">
                        <label for="docPath" class="form-label">Nom du QCM</label>
                        <input type="text" name="libelleQcm" id="libelleQcm" class="form-control" required>
                        <input type="hidden" name="idCours" value="<?= $idCours; ?>">
                        <input type="submit" value="Créer" class="btn btn-primary">
                    </form>
                <?php endif; ?>
                
                <?php elseif (isset($_GET['eval']) && $_GET['eval'] === 'rendu'): ?>
                <h3>Rendu</h3>
                <div class="list-group">
                    <div class="card-header">
                        Liste des Devoirs
                    </div>
                    <ul class="list-group">
                        <?php foreach ($devoirs as $devoir): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">
                                        <a href='voirDevoir.php?id=<?= htmlspecialchars($devoir['idDevoir']); ?>&idCours=<?= $idCours; ?>' class="text-decoration-none">
                                            <?= htmlspecialchars($devoir['titre']); ?>
                                        </a>
                                    </h5>
                                    <p class="mb-1">Date limite : <?= htmlspecialchars($devoir['dateMax']); ?></p>
                                </div>
                                <?php if ($user_role === 'profs'): ?>
                                    <div>
                                        <a href='modifierDevoir.php?idDevoir=<?= htmlspecialchars($devoir['idDevoir']); ?>&idCours=<?= $idCours; ?>' class="btn btn-warning btn-sm">Modifier</a>
                                        <a href='supprimerDevoir.php?idDevoir=<?= htmlspecialchars($devoir['idDevoir']); ?>&idCours=<?= $idCours; ?>' class="btn btn-danger btn-sm">Supprimer</a>                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <br><br>
                <?php if ($user_role === 'profs'): ?>
                    <h3>Ajouter un Devoir</h3>
                    <form action="ajouterDevoir.php" method="post">
                        <div class="mb-3">
                            <label for="titre" class="form-label">Titre du Devoir</label>
                            <input type="text" name="titre" id="titre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="dateMax" class="form-label">Date Limite</label>
                            <input type="datetime-local" name="dateMax" id="dateMax" class="form-control" required>
                        </div>
                        <input type="hidden" name="idCours" value="<?= $idCours; ?>">
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
            

            <!-- Discussion -->
            <?php elseif ($onglet === 'discussion'): ?>
                <h2>Discussion</h2>
                <div class="chat-box" style="border: 1px solid #ccc; padding: 10px; max-height: 400px; overflow-y: auto;">
                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $message): ?>
                            <div class="message">
                                <strong><?= htmlspecialchars($message['envoyeur']); ?></strong> :
                                <?= htmlspecialchars($message['contenu']); ?>
                                <br>
                                <small style="color: gray;"><?= htmlspecialchars($message['dateEnvoi']); ?></small>
                            </div>
                            <hr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Aucun message pour le moment.</p>
                    <?php endif; ?>
                </div>
                <form action="envoyerMessageDisc.php" method="POST" class="mt-3">
                    <input type="hidden" name="idCours" value="<?= $idCours; ?>">
                    <input type="hidden" name="typeEnvoyeur" value="<?= $user_role === 'eleves' ? 'eleves' : 'profs'; ?>">
                    <input type="hidden" name="idEnvoyeur" value="<?= $user_id; ?>">
                    <div class="mb-3">
                        <label for="contenu" class="form-label">Votre message</label>
                        <textarea name="contenu" id="contenu" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                </form>

            <!-- Messagerie -->
            <?php elseif ($onglet === 'messagerie'): ?>
                <h2>Messagerie</h2>
                <form action="nouveauMessage.php" method="get">
                    <input type="hidden" name="idCours" value="<?= $idCours; ?>">
                    <button type="submit" class="btn btn-outline-primary"><i class="bi bi-pencil"> Nouveau message</i></button>
                </form>
            <?php if (empty($messages)): ?>
                <p>Aucun message reçu.</p>
            <?php else: ?>
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-primary">De</th>
                            <th class="text-primary">Message</th>
                            <th class="text-primary">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $message): ?>
                            <tr class="<?= $message['lu'] ? '' : 'table-primary'; ?>" onclick="window.location.href='voirMessage.php?id=<?= $message['idMessage']?>&idCours=<?= $idCours?>'">
                                <td><?= htmlspecialchars($message['envoyeur_nom']); ?></td>
                                <td><?= htmlspecialchars(substr($message['contenu'], 0, 50)) . '...'; ?></td>
                                <td><?= htmlspecialchars($message['dateEnvoi']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>

            <!-- Séances -->
            <?php elseif ($onglet === 'seances'): ?>
            <h2>Séances</h2>
            <div class="accordion" id="accordionSeances">
                <?php foreach ($seances as $index => $seance): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?= $index; ?>">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $index; ?>" aria-expanded="false" aria-controls="collapse<?= $index; ?>">
                                Séance du <?= htmlspecialchars($seance['datetimeDebut']); ?> au <?= htmlspecialchars($seance['datetimeFin']); ?>
                            </button>
                        </h2>
                        <div id="collapse<?= $index; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $index; ?>">
                            <div class="accordion-body">
                                <h5>Détails de la séance</h5>
                                <ul>
                                    <li><strong>Date de début :</strong> <?= htmlspecialchars($seance['datetimeDebut']); ?></li>
                                    <li><strong>Date de fin :</strong> <?= htmlspecialchars($seance['datetimeFin']); ?></li>
                                </ul>
                
                                <h5>Contenu de la séance</h5>
                                <p><?= nl2br(htmlspecialchars($seance['contenu'])); ?></p>
                
                                <?php if ($user_role === 'profs'): ?>
                                    <h5>Modifier le contenu</h5>
                                    <form action="modifierContenuSeance.php" method="POST">
                                        <input type="hidden" name="idSeance" value="<?= $seance['idSeance']; ?>">
                                        <input type="hidden" name="idCours" value="<?= $idCours; ?>">
                                        <div class="mb-3">
                                            <label for="contenuSeance<?= $index; ?>" class="form-label">Contenu</label>
                                            <textarea name="contenu" id="contenuSeance<?= $index; ?>" class="form-control" rows="5" required><?= htmlspecialchars($seance['contenu']); ?></textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Modifier</button>
                                    </form>
                                <?php endif; ?>
                                <br>
                                <h5>Documents associés</h5>
                                <?php
                                // Récupérer les documents associés à cette séance
                                $query = "SELECT * FROM doccours WHERE idSeance = :idSeance";
                                $stmt = $conn->prepare($query);
                                $stmt->execute(['idSeance' => $seance['idSeance']]);
                                $documents = $stmt->fetchAll();
                                ?>
                                <?php if (!empty($documents)): ?>
                                            <table class="table table-striped">
                                                <tbody>
                                                    <?php foreach ($documents as $document): ?>
                                                        <tr>
                                                            <td>
                                                                <a href="<?= htmlspecialchars($document['docPath']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                                                    <?= htmlspecialchars($document['nomDocCours']); ?>

                                                                </a>
                                                            </td>
                                                            <?php if ($user_role === 'profs'): ?>
                                                                <td>
                                                                    <a href="supprimerDocCours.php?id=<?= $document['idDocCours']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce document ?')">
                                                                        <i class="bi bi-trash"></i> Supprimer
                                                                    </a>
                                                                </td>
                                                            <?php endif; ?>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                            <?php else: ?>
                                    <p>Aucun document associé à cette séance.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

                <!-- Notes -->
            <?php elseif ($onglet === 'notes'): ?>
                <h2>Notes</h2>
                <?php if ($user_role === 'eleves'): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Evaluation</th>
                                <th>Coefficient</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listeNotes as $note): ?>
                                <tr>
                                    <td><?= htmlspecialchars($note['evaluation_nom']); ?></td>
                                    <td><?= htmlspecialchars($note['coef']); ?></td>
                                    <td><?= htmlspecialchars($note['note']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif ?>

            <?php else: ?>
                <p>Onglet inconnu.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>