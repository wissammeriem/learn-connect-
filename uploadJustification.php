<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['user_id'])) {
    header("Location: accueil.php");
        exit();
    }

    $type = $_POST['type']; // 'absence' ou 'retard'
    $idSeance = intval($_POST['idSeance']); // On récupère bien l'idSeance du formulaire
    $user_id = intval($_SESSION['user_id']);

    // Vérifier que le type est valide
    if (!in_array($type, ['absence', 'retard'])) {
        die("Type de justification invalide.");
    }

    // Vérifier si un fichier a été uploadé
    if (isset($_FILES['justification']) && $_FILES['justification']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['justification']['tmp_name'];
        $file_name = basename($_FILES['justification']['name']);
        $file_size = $_FILES['justification']['size'];
        $file_type = mime_content_type($file_tmp);
        $upload_dir = 'uploads/justifications/';
        $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];

        // Vérifier le type de fichier
        if (!in_array($file_type, $allowed_types)) {
            die("Type de fichier non autorisé. Seuls les fichiers PDF, JPEG et PNG sont acceptés.");
        }

        // Vérifier la taille du fichier (limite : 5 Mo)
        if ($file_size > 5 * 1024 * 1024) {
            die("Le fichier est trop volumineux. La taille maximale autorisée est de 5 Mo.");
        }

        // Générer un nom de fichier unique pour éviter les conflits
        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
        $unique_file_name = uniqid('justification_', true) . '.' . $file_extension;
        $file_path = $upload_dir . $unique_file_name;

        // Déplacer le fichier uploadé
        if (move_uploaded_file($file_tmp, $file_path)) {
            // Insérer la justification dans la base de données
            $conn = getDatabaseConnection();
            $query = "INSERT INTO justifications (idEleve, idSeance, docPath, type, accepte) 
                      VALUES (:idEleve, :idSeance, :docPath, :type, NULL)";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                'idEleve' => $user_id,
                'idSeance' => $idSeance,
                'docPath' => $file_path,
                'type' => $type
            ]);

            header("Location: administratif.php?success=1");
            exit();
        } else {
            die("Erreur lors de l'upload du fichier.");
        }
    } else {
        die("Aucun fichier sélectionné ou erreur lors de l'upload.");
    }
} else {
    header("Location: administratif.php");
    exit();
}
