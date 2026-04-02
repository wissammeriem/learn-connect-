<?php
require 'config.php';

// Vérifier si l'utilisateur est déjà connecté
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Détecter le type d'utilisateur à partir de l'URL
$type = isset($_GET['type']) ? $_GET['type'] : 'eleves';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['mail'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    try {
        // Connexion à la base de données
        $conn = getDatabaseConnection();

        // Vérifier dans chaque table en fonction du type d'utilisateur
        $table = null;
        switch ($type) {
            case 'eleves':
                $table = 'eleves';
                $idColumn = 'idEleves';
                break;
            case 'profs':
                $table = 'profs';
                $idColumn = 'idProf';
                break;
            case 'admin':
                $table = 'admin';
                $idColumn = 'idAdmin';
                break;
            case 'tuteurs':
                $table = 'tuteurs';
                $idColumn = 'idTuteur';
                break;
            default:
                $error = "Type d'utilisateur invalide.";
                break;
        }

        if ($table) {
            $stmt = $conn->prepare("SELECT * FROM $table WHERE mail = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Stocker les informations utilisateur dans la session
                $_SESSION['user_id'] = $user[$idColumn];
                $_SESSION['user_name'] = $user['nom'];
                $_SESSION['user_email'] = $user['mail'];
                $_SESSION['user_role'] = $type;

                // Rediriger vers la page d'accueil
                header("Location: index.php");
                exit();
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        }
    } catch (PDOException $e) {
        $error = "Erreur lors de la connexion : " . htmlspecialchars($e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <?php include("links.php"); ?>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <?php if ($type === 'admin'): ?>
                <i class="bi bi-shield-lock"></i>
                <h2>Connexion Administrateur</h2>
                <p>Accédez au panel de gestion</p>
            <?php elseif ($type === 'eleves'): ?>
                <i class="bi bi-mortarboard"></i>
                <h2>Connexion Élève</h2>
                <p>Accédez à votre espace personnel</p>
            <?php elseif ($type === 'profs'): ?>
                <i class="bi bi-person-circle"></i>
                <h2>Connexion Professeur</h2>
                <p>Accédez à votre espace enseignant</p>
            <?php elseif ($type === 'tuteurs'): ?>
                <i class="bi bi-briefcase"></i>
                <h2>Connexion Tuteur</h2>
                <p>Accédez à votre espace de supervision</p>
            <?php else: ?>
                <i class="bi bi-question-circle"></i>
                <h2>Connexion</h2>
                <p>Veuillez sélectionner un type d'utilisateur valide</p>
            <?php endif; ?>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) . '?type=' . htmlspecialchars($type); ?>" method="POST" autocomplete="off">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="mail" required placeholder="Votre email">
            </div>
            
            <div class="mb-3 password-wrapper">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
                <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
            </div>
            
            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i> Se connecter
            </button>
        </form>

        <a href="accueil.php" class="back-link">
            <i class="bi bi-arrow-left me-1"></i> Retour à l'accueil
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email').focus();
            
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('bi-eye');
                this.classList.toggle('bi-eye-slash');
            });
            
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Connexion...';
                btn.disabled = true;
            });
        });
    </script>
</body>
</html>