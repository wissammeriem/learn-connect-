<?php 
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: accueil.php");
    exit();
}

$conn = getDatabaseConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role']; // 'eleves', 'profs', 'admin', 'tuteurs'

// Récupérer le nombre de messages non lus
$query = "
    SELECT COUNT(*) AS non_lus
    FROM messages
    WHERE idDestinataire = :user_id AND typeDestinataire = :user_role AND lu = 0";
$stmt = $conn->prepare($query);
$stmt->execute(['user_id' => $user_id, 'user_role' => $user_role]);
$result = $stmt->fetch();
$messages_non_lus = $result['non_lus'];

$current_page = basename($_SERVER['PHP_SELF']); // Récupère le nom du fichier actuel

include 'links.php';
?>



<aside class="sidebar">
        <div class="logo">
            <?php if ($user_role === 'admin'): ?>
                <a href="index.php">
            <i class="bi bi-shield-lock"></i> LearnConnect
                </a>
            <?php elseif ($user_role === 'eleves'): ?>
                <a href="index.php">
            <i class="bi bi-mortarboard"></i> LearnConnect
                </a>
            <?php elseif ($user_role === 'profs'): ?>
                <a href="index.php">
            <i class="bi bi-person-circle"></i> LearnConnect
                </a>
            <?php elseif ($user_role === 'tuteurs'): ?>
                <a href="index.php">
            <i class="bi bi-briefcase"></i> LearnConnect
                </a>
            <?php endif; ?>
            
        </div>
        <!-- Bouton pour mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <nav>
            <?php if ($user_role === 'admin'): ?>
                <a href="administratif.php" class="nav-link <?= $current_page === 'dashboard-admin.php' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i> Administration
                </a>
                <a href="documentsAdministratifs.php" class="nav-link <?= $current_page === 'dashboard-admin.php' ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-person"></i> Documents administratifs
                </a>
                <a href="gestion_utilisateurs.php" class="nav-link <?= $current_page === 'gestion_utilisateurs.php' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Utilisateurs
                </a>
                <a href="statistiques.php" class="nav-link <?= $current_page === 'statistiques.php' ? 'active' : '' ?>">
                    <i class="bi bi-bar-chart"></i> Statistiques
                </a>
            <?php elseif ($user_role === 'eleves' || $user_role === 'profs'): ?>
                <a href="monProfil.php" class="nav-link <?= $current_page === 'monProfil.php' ? 'active' : '' ?>">
                    <i class="bi bi-person"></i> Mon profil
                </a>
                <a href="mesCours.php" class="nav-link <?= $current_page === 'mesCours.php' ? 'active' : '' ?>">
                    <i class="bi bi-journal-bookmark"></i> Mes cours
                </a>
                <a href="mesEvaluations.php" class="nav-link <?= $current_page === 'mesEvaluations.php' ? 'active' : '' ?>">
                    <i class="bi bi-check-circle"></i> Mes évaluations
                </a>
                <?php if ($user_role === 'eleves'): ?>
                    <a href="mesNotes.php" class="nav-link <?= $current_page === 'mesNotes.php' ? 'active' : '' ?>">
                        <i class="bi bi-clipboard-data"></i> Mes notes
                    </a>
                    <?php elseif ($user_role === 'profs'): ?>
                    <a href="administratif.php" class="nav-link <?= $current_page === 'administratif.php' ? 'active' : '' ?>">
                        <i class="bi bi-people"></i> Absences & Retards
                    </a>
                    <?php endif; ?>
            <?php elseif ($user_role === 'tuteurs'): ?>
                <a href="monProfil.php" class="nav-link <?= $current_page === 'monProfil.php' ? 'active' : '' ?>">
                    <i class="bi bi-person"></i> Mon profil
                </a>
            <?php endif; ?>
            <a href="EDT.php" class="nav-link <?= $current_page === 'emploiDuTemps.php' ? 'active' : '' ?>">
                <i class="bi bi-calendar3"></i> Emploi du temps
            </a>
            <a href="messagerie.php" class="nav-link position-relative <?= $current_page === 'messagerie.php' ? 'active' : '' ?>">
                <i class="bi bi-envelope"></i> Messagerie
                <?php if ($messages_non_lus > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?= $messages_non_lus; ?>
                    </span>
                <?php endif; ?>
            </a>
            
            
            <a href="deconnexion.php" class="nav-link <?= $current_page === 'deconnexion.php' ? 'active' : '' ?>">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </a>
        </nav>
</aside>