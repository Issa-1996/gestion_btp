<?php
// Configuration de base
define('DB_HOST', 'localhost');
define('DB_NAME', 'btp_management');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    // Connexion à la base de données
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Tester la connexion
    $pdo->query("SELECT 1");
    echo "Connexion à la base de données réussie!\n";
    
    // Tester l'accès aux tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "\nTables dans la base de données:";
    print_r($tables);
    
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage() . "\n");
}
