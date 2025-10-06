<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuration de base
define('BASE_URL', '/btp');

// Charger la configuration de la base de données
require_once __DIR__ . '/database.php';

// Charger les constantes de l'application
require_once __DIR__ . '/constants.php';

try {
    // Connexion à la base de données avec PDO
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Fonction pour rediriger vers une URL
function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fonction pour vérifier les permissions
function hasPermission($role) {
    if (!isset($_SESSION['role'])) {
        return false;
    }
    return $_SESSION['role'] === $role;
}

// Fonction pour échapper les sorties HTML
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Fonction csrfField maintenue pour la compatibilité, mais retourne une chaîne vide
function csrfField() {
    return '';
}
?>
