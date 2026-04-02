<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuration de la base de données
$dbhost = "localhost";
$dbname = "projettechno";
$dbuser = "root"; 
$dbpass = "";

// Fonction pour établir une connexion PDO
function getDatabaseConnection() {
    global $dbhost, $dbname, $dbuser, $dbpass;
    try {
        $conn = new PDO("mysql:host=$dbhost;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $conn;
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}

$conn = getDatabaseConnection();
?>