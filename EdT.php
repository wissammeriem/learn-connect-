<?php
require_once 'config.php';

if (!isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit;
}

$user_role = $_SESSION['user_role'];
$user_id = $_SESSION['user_id'];

$conn = getDatabaseConnection();

if ($user_role === 'admin') {
    $profs = $conn->query("SELECT idProf, nom, prenom FROM profs ORDER BY nom")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emploi du temps</title>
    <?php include("links.php"); ?>

</head>
<body class="p-4">
<?php include("navbar.php"); ?>

<div class="main-content">
    <div class="container mt-5">
        <div class="hero-section">
            <h1>Emploi du temps</h1>
        </div>
        <?php if ($user_role === 'admin'): ?>
        <div class="container">
            <form method="GET" class="row g-3 mb-4" id="filters">
                <div class="col-md-3">
                    <label for="niveau" class="form-label">Niveau</label>
                    <input type="text" id="niveau" name="niveau" class="form-control" value="<?= htmlspecialchars($_GET['niveau'] ?? '') ?>" />
                </div>
                <div class="col-md-2">
                    <label for="groupe" class="form-label">Groupe</label>
                    <input type="number" id="groupe" name="groupe" class="form-control" value="<?= htmlspecialchars($_GET['groupe'] ?? '') ?>" />
                </div>
                <div class="col-md-3">
                    <label for="idProf" class="form-label">Professeur</label>
                    <select id="idProf" name="idProf" class="form-select">
                        <option value="">-- Tous --</option>
                        <?php foreach ($profs as $prof): ?>
                            <option value="<?= $prof['idProf'] ?>" <?= (isset($_GET['idProf']) && $_GET['idProf'] == $prof['idProf']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($prof['nom'] . ' ' . $prof['prenom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 align-self-end">
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                </div>
                <div class="col-md-2 align-self-end text-end">
                    <a href="seance_form.php" class="btn btn-primary">Ajouter une séance</a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div id='calendar'></div>
    </div>
</div>

<!-- Modal Bootstrap -->
<div class="modal fade" id="seanceModal" tabindex="-1" aria-labelledby="seanceModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="seanceModalLabel">Détails de la séance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <div id="modal-content-details">
          <!-- Les détails de la séance sont injectés ici -->
        </div>
      </div>
      <div class="modal-footer" id="modal-footer-actions">
        <!-- Les boutons Modifier/Supprimer sont injectés ici si admin -->
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const params = new URLSearchParams(window.location.search);

    // Ajoute le rôle et l'id utilisateur dans les paramètres pour l'appel AJAX
    params.set('role', '<?= $user_role ?>');
    params.set('user_id', '<?= $user_id ?>');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        locale: 'fr',
        eventClick: function(info) {
    axios.get('get_seance_details.php', { params: { idSeance: info.event.id } })
        .then(response => {
            const seance = response.data;
            console.log(seance); // Ajoute ceci pour debug

            let html = `
                <strong>Cours :</strong> ${seance.titre}<br>
                <strong>Professeur :</strong> ${seance.prof_prenom} ${seance.prof_nom}<br>
                <strong>Niveau :</strong> ${seance.niveau}<br>
                <strong>Groupe :</strong> ${seance.groupe}<br>
                <strong>Début :</strong> ${seance.datetimeDebut}<br>
                <strong>Fin :</strong> ${seance.datetimeFin}<br>
                <strong>Salle :</strong> ${seance.salle ?? 'Non renseignée'}<br>
                <strong>Contenu :</strong> ${seance.contenu ?? ''}<br>
            `;
            document.getElementById('modal-content-details').innerHTML = html;

                    // Affiche les boutons Modifier/Supprimer si admin
                    let footer = '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>';
                    <?php if ($user_role === 'admin'): ?>
                        footer += `<a href="modifier_seance.php?idSeance=${seance.idSeance}" class="btn btn-warning me-2">Modifier</a>`;
                        footer += `<a href="supprimer_seance.php?idSeance=${seance.idSeance}" class="btn btn-danger" onclick="return confirm('Supprimer cette séance ?');">Supprimer</a>`;
                    <?php endif; ?>
                    document.getElementById('modal-footer-actions').innerHTML = footer;

                    // Affiche le modal
                    var myModal = new bootstrap.Modal(document.getElementById('seanceModal'));
                    myModal.show();
                })
                .catch(error => {
                    alert('Erreur lors du chargement des détails de la séance.');
                });
        },
        events: function(fetchInfo, successCallback, failureCallback) {
            axios.get('get_seances.php', { params: Object.fromEntries(params.entries()) })
                .then(response => {
                    successCallback(response.data);
                })
                .catch(error => {
                    console.error('Erreur de chargement :', error);
                    failureCallback(error);
                });
        }
    });
    calendar.render();
});
</script>
</body>
</html>