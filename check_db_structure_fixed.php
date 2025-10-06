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
    
    // Vérifier la connexion
    $pdo->query("SELECT 1");
    
    // Récupérer la liste des tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        die("Aucune table trouvée dans la base de données 'btp_management'\n");
    }
    
    echo "=== Structure de la base de données ===\n\n";
    
    foreach ($tables as $table) {
        echo "Table: $table\n";
        echo str_repeat("=", strlen($table) + 7) . "\n\n";
        
        // Afficher les colonnes
        echo "Colonnes:\n";
        $columns = $pdo->query("DESCRIBE `$table`")->fetchAll();
        
        // En-tête du tableau
        echo str_pad("Champ", 30) . str_pad("Type", 25) . str_pad("Null", 8) . "Clé\n";
        echo str_repeat("-", 70) . "\n";
        
        foreach ($columns as $col) {
            echo str_pad($col['Field'], 30) . 
                 str_pad($col['Type'], 25) . 
                 str_pad($col['Null'], 8) . 
                 $col['Key'] . "\n";
        }
        
        // Afficher les clés étrangères
        $fks = $pdo->query("
            SELECT 
                COLUMN_NAME, 
                CONSTRAINT_NAME, 
                REFERENCED_TABLE_NAME, 
                REFERENCED_COLUMN_NAME
            FROM 
                INFORMATION_SCHEMA.KEY_COLUMN_USAGE
            WHERE 
                TABLE_SCHEMA = DATABASE() AND 
                TABLE_NAME = '$table' AND
                REFERENCED_TABLE_NAME IS NOT NULL
        ")->fetchAll();
        
        if (!empty($fks)) {
            echo "\nClés étrangères:\n";
            foreach ($fks as $fk) {
                echo "- {$fk['COLUMN_NAME']} -> {$fk['REFERENCED_TABLE_NAME']}({$fk['REFERENCED_COLUMN_NAME']})\n";
            }
        }
        
        echo "\n" . str_repeat("-", 50) . "\n\n";
    }
    
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage() . "\n");
}
