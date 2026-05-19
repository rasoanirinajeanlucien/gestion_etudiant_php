<?php
// config.php - Configuration de la base de données
session_start();

// Configuration BDD
define('DB_HOST', 'localhost');
define('DB_NAME', 'fitantanana_mpianatra');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Fuseau horaire
date_default_timezone_set('Europe/Paris');

// Fonction pour récupérer l'utilisateur connecté
function getCurrentUser($pdo) {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Fonction pour récupérer tous les utilisateurs
function getAllUsers($pdo, $search = '') {
    if ($search) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE nom LIKE ? OR email LIKE ? ORDER BY nom");
        $stmt->execute(["%$search%", "%$search%"]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users ORDER BY nom");
        $stmt->execute();
    }
    return $stmt->fetchAll();
}
?>