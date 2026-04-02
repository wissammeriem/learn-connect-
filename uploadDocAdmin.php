<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier si l'utilisateur est connecté et est un administrateur
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: accueil.php");
        exit();
    }

    // Vérifier si un fichier a été uploadé
    if (isset($_FILES['docFile']) && $_FILES['docFile']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['docFile']['tmp_name'];
        $file_name = basename($_FILES['docFile']['name']);
        $file_size = $_FILES['docFile']['size'];
        $file_type = mime_content_type($file_tmp);
        $upload_dir = 'uploads/docAdmin/';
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
        $unique_file_name = uniqid('document_', true) . '.' . $file_extension;
        $file_path = $upload_dir . $unique_file_name;

        // Déplacer le fichier uploadé
        if (move_uploaded_file($file_tmp, $file_path)) {
            // Insérer le document dans la base de données
            $conn = getDatabaseConnection();
            $eleveId = intval($_POST['eleveId']); // ID de l'élève (0 pour tous les élèves)
            $query = "INSERT INTO docadmin (docPath, idEleve) VALUES (:docPath, :idEleve)";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                'docPath' => $file_path,
                'idEleve' => $eleveId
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
    header("Location: documentsAdministratifs.php");
    exit();
}
?>