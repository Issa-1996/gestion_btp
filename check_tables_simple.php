<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier la connexion à la base de données
    $pdo->query('SELECT 1');
    echo "Connexion à la base de données réussie.\n\n";
    
    // Vérifier les tables existantes
    $tables = [
        'users',
        'projets',
        'tasks',
        'materiaux',
        'categories',
        'suppliers'
    ];
    
    echo "Tables existantes :\n";
    echo "------------------\n";
    
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        $exists = $stmt->rowCount() > 0;
        
        if ($exists) {
            echo "- $table : OK\n";
        } else {
            echo "- $table : NON TROUVÉE\n";
        }
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code : " . $e->getCode() . "\n";
}
?>
