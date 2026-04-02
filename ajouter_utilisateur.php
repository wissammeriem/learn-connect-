<?php
require_once 'config.php';


if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
    exit();
}


$allowedRoles = ['admin', 'prof', 'eleve', 'tuteur'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    if (!in_array($role, $allowedRoles)) {
        $error = "Rôle invalide.";
    } else {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $mail = trim($_POST['mail'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['passwordConfirm'] ?? '';

        // Vérifier que l'email n'existe pas déjà dans une des tables utilisateurs
        $tables = ['admin', 'profs', 'eleves', 'tuteurs'];
        $emailExists = false;
        foreach ($tables as $table) {
            $stmt = $conn->prepare("SELECT COUNT(*) FROM $table WHERE mail = ?");
            $stmt->execute([$mail]);
            if ($stmt->fetchColumn() > 0) {
                $emailExists = true;
                break;
            }
        }
        if ($emailExists) {
            $error = "Cette adresse email est déjà utilisée par un autre utilisateur.";
        }

        if (empty($nom) || empty($prenom) || empty($mail) || empty($password) || empty($passwordConfirm)) {
            $error = "Veuillez remplir tous les champs obligatoires.";
        } elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
            $error = "Email invalide.";
        } elseif ($password !== $passwordConfirm) {
            $error = "Les mots de passe ne correspondent pas.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            try {
                switch ($role) {
                    case 'admin':
                        $stmt = $conn->prepare("INSERT INTO admin (nom, prenom, mail, password) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$nom, $prenom, $mail, $hashedPassword]);
                        break;
                    case 'prof':
                        $discipline = trim($_POST['discipline'] ?? '');
                        if (empty($discipline)) {
                            $error = "Veuillez renseigner la discipline.";
                            break;
                        }
                        $stmt = $conn->prepare("INSERT INTO profs (nom, prenom, mail, password, discipline) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$nom, $prenom, $mail, $hashedPassword, $discipline]);
                        break;
                    case 'eleve':
                        $niveau = trim($_POST['niveau'] ?? '');
                        $groupe = intval($_POST['groupe'] ?? 0);
                        if (empty($niveau) || !$groupe) {
                            $error = "Veuillez renseigner le niveau et le groupe.";
                            break;
                        }
                        $stmt = $conn->prepare("INSERT INTO eleves (nom, prenom, mail, password, niveau, groupe) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$nom, $prenom, $mail, $hashedPassword, $niveau, $groupe]);
                        break;
                    case 'tuteur':
                        $idEleve = intval($_POST['idEleve'] ?? 0);
                        if (!$idEleve) {
                            $error = "Veuillez renseigner l'ID de l'élève associé.";
                            break;
                        }
                        $stmt = $conn->prepare("INSERT INTO tuteurs (nom, prenom, mail, password, idEleve) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$nom, $prenom, $mail, $hashedPassword, $idEleve]);
                        break;
                }

                if (!$error) {
                    $_SESSION['comptes_crees'][] = [
                        'email' => $mail,
                        'mot_de_passe' => $password,
                        'role' => $role,
                        'date_creation' => date('Y-m-d H:i:s')
                    ];

                    $success = "Utilisateur ajouté avec succès.";
                    $_POST = [];
                }
            } catch (PDOException $e) {
                $error = "Erreur lors de l'ajout : " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
    <?php include("links.php") ?>

    <script>
        function toggleFields() {
            const role = document.getElementById('role').value;
            document.querySelectorAll('.role-specific').forEach(el => el.style.display = 'none');
            if (role === 'prof') {
                document.getElementById('prof-fields').style.display = 'block';
            } else if (role === 'eleve') {
                document.getElementById('eleve-fields').style.display = 'block';
            } else if (role === 'tuteur') {
                document.getElementById('tuteur-fields').style.display = 'block';
            }
        }
        window.onload = toggleFields;
    </script>
</head>
<body>
<?php include("navbar.php"); ?>
<div class="main-content">
<div class="container">
    <div class="hero-section d-flex align-items-center mb-4">
        <i class="bi bi-person-gear display-3 me-3 icon-title"></i>
        <h1 class="fw-bold">Gestion des utilisateurs</h1>
    </div>
    <div class="card mx-auto" style="max-width: 700px;">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="mb-3">
                <label for="role" class="form-label">Rôle *</label>
                <select name="role" id="role" class="form-select" onchange="toggleFields()" required>
                    <option value="">-- Sélectionner un rôle --</option>
                    <option value="admin" <?= (($_POST['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="prof" <?= (($_POST['role'] ?? '') === 'prof') ? 'selected' : '' ?>>Prof</option>
                    <option value="eleve" <?= (($_POST['role'] ?? '') === 'eleve') ? 'selected' : '' ?>>Élève</option>
                    <option value="tuteur" <?= (($_POST['role'] ?? '') === 'tuteur') ? 'selected' : '' ?>>Tuteur</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="nom" class="form-label">Nom *</label>
                <input type="text" name="nom" id="nom" class="form-control" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom *</label>
                <input type="text" name="prenom" id="prenom" class="form-control" required value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label for="mail" class="form-label">Email *</label>
                <input type="email" name="mail" id="mail" class="form-control" required value="<?= htmlspecialchars($_POST['mail'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe *</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="passwordConfirm" class="form-label">Confirmer le mot de passe *</label>
                <input type="password" name="passwordConfirm" id="passwordConfirm" class="form-control" required>
            </div>

            <!-- Champs spécifiques -->
            <div id="prof-fields" class="role-specific">
                <div class="mb-3">
                    <label for="discipline" class="form-label">Discipline *</label>
                    <input type="text" name="discipline" id="discipline" class="form-control" value="<?= htmlspecialchars($_POST['discipline'] ?? '') ?>">
                </div>
            </div>

            <div id="eleve-fields" class="role-specific">
                <div class="mb-3">
                    <label for="niveau" class="form-label">Niveau *</label>
                    <input type="text" name="niveau" id="niveau" class="form-control" value="<?= htmlspecialchars($_POST['niveau'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="groupe" class="form-label">Groupe *</label>
                    <input type="number" name="groupe" id="groupe" class="form-control" value="<?= htmlspecialchars($_POST['groupe'] ?? '') ?>">
                </div>
            </div>

            <div id="tuteur-fields" class="role-specific">
                <div class="mb-3">
                    <label for="idEleve" class="form-label">ID Élève associé *</label>
                    <input type="number" name="idEleve" id="idEleve" class="form-control" value="<?= htmlspecialchars($_POST['idEleve'] ?? '') ?>">
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-primary">Ajouter</button>
                <div>
                    <a href="comptes_crees.php" class="btn btn-secondary me-2">Comptes créés</a>
                </div>
            </div>
        </form>
    </div>
</div>
</div>

</body>
</html>

