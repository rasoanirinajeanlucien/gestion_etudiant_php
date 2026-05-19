<?php
// ajax_search.php - API pour la recherche AJAX
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Non authentifié']);
    exit();
}

// Récupérer le terme de recherche
$search = $_GET['search'] ?? '';

// Rechercher les utilisateurs
$users = getAllUsers($pdo, $search);

// Retourner en JSON
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'users' => $users,
    'count' => count($users)
]);
?>