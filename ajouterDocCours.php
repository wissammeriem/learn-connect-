<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier si l'utilisateur est connecté et est un professeur
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'profs') {
    header("Location: accueil.php");
        exit();
    }

    // Récupérer les données du formulaire
    $idSeance = isset($_POST['idSeance']) ? intval($_POST['idSeance']) : null; // ID de la séance (null si non spécifié)
    $idCours = isset($_POST['idCours']) ? intval($_POST['idCours']) : 0; // ID du cours
    $nomDocCours = isset($_POST['nomDocCours']) ? htmlspecialchars(trim($_POST['nomDocCours'])) : '';

    // Vérifier que les champs obligatoires sont remplis
    if (empty($idCours) || empty($nomDocCours)) {
        header("Location: cours.php?onglet=documents&id=$idCours&error=missing_fields");
        exit();
    }

    // Vérifier si un fichier a été uploadé
    if (isset($_FILES['docFile']) && $_FILES['docFile']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['docFile']['tmp_name'];
        $file_name = basename($_FILES['docFile']['name']);
        $file_size = $_FILES['docFile']['size'];
        $file_type = mime_content_type($file_tmp);
        $upload_dir = 'uploads/docCours/';
        $allowed_types = [
            'application/pdf', // PDF
            'application/msword', // Word (ancien format)
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // Word (nouveau format)
            'application/vnd.ms-powerpoint', // PowerPoint (ancien format)
            'application/vnd.openxmlformats-officedocument.presentationml.presentation', // PowerPoint (nouveau format)
            'application/vnd.ms-excel', // Excel (ancien format)
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // Excel (nouveau format)
            'image/jpeg', // JPEG
            'image/png', // PNG
            'image/gif', // GIF
            'image/svg+xml', // SVG
            'video/mp4', // MP4
            'video/webm', // WebM
            'video/x-msvideo', // AVI
            'audio/mpeg', // MP3
            'audio/wav', // WAV
            'application/zip', // ZIP
            'application/x-rar-compressed', // RAR
            'text/plain', // TXT
            'text/html', // HTML
            'application/x-ipynb+json' // Jupyter Notebooks
        ];
        // Vérifier le type de fichier
        if (!in_array($file_type, $allowed_types)) {
            header("Location: cours.php?onglet=documents&id=$idCours&error=invalid_file_type");
            exit();
        }

        // Vérifier la taille du fichier (limite : 5 Mo)
        if ($file_size > 5 * 1024 * 1024) {
            header("Location: cours.php?onglet=documents&id=$idCours&error=file_too_large");
            exit();
        }

        // Générer un nom de fichier unique pour éviter les conflits
        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
        $unique_file_name = uniqid('document_', true) . '.' . $file_extension;
        $file_path = $upload_dir . $unique_file_name;

        // Déplacer le fichier uploadé
        if (move_uploaded_file($file_tmp, $file_path)) {
            // Insérer le document dans la base de données
            $conn = getDatabaseConnection();
            $query = "INSERT INTO doccours (docPath, idCours, idSeance, nomDocCours) VALUES (:docPath, :idCours, :idSeance, :nomDocCours)";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                'docPath' => $file_path,
                'idCours' => $idCours,
                'idSeance' => $idSeance,
                'nomDocCours' => $nomDocCours
            ]);

            header("Location: cours.php?onglet=documents&id=$idCours&success=1");
            exit();
        } else {
            header("Location: cours.php?onglet=documents&id=$idCours&error=upload_failed");
            exit();
        }
    } else {
        header("Location: cours.php?onglet=documents&id=$idCours&error=no_file");
        exit();
    }
} else {
    header("Location: cours.php");
    exit();
}