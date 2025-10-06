<?php
require_once __DIR__ . '/config/init.php';

try {
    // Récupérer la liste des tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    echo "=== Tables dans la base de données ===\n\n";
    
    foreach ($tables as $table) {
        echo "Table: $table\n";
        
        // Afficher les colonnes
        $columns = $pdo->query("DESCRIBE `$table`")->fetchAll(PDO::FETCH_ASSOC);
        echo "Colonnes:\n";
        foreach ($columns as $col) {
            echo "- {$col['Field']} ({$col['Type']})\n";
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
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($fks)) {
            echo "Clés étrangères:\n";
            foreach ($fks as $fk) {
                echo "- {$fk['COLUMN_NAME']} -> {$fk['REFERENCED_TABLE_NAME']}({$fk['REFERENCED_COLUMN_NAME']})\n";
            }
        }
        
        echo "\n" . str_repeat("-", 50) . "\n\n";
    }
    
} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage() . "\n");
}
