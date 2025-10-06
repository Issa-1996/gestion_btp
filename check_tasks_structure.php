<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier si la table tasks existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'tasks'");
    if ($stmt->rowCount() === 0) {
        die("La table 'tasks' n'existe pas dans la base de données.\n");
    }
    
    // Afficher la structure de la table
    echo "=== Structure de la table tasks ===\n";
    $stmt = $pdo->query("DESCRIBE tasks");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ") " . 
             ($row['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . 
             (!empty($row['Default']) ? " DEFAULT '" . $row['Default'] . "'" : '') . 
             "\n";
    }
    
    // Afficher les contraintes de clé étrangère
    echo "\n=== Contraintes de clé étrangère ===\n";
    $stmt = $pdo->query("
        SELECT 
            COLUMN_NAME, 
            CONSTRAINT_NAME, 
            REFERENCED_TABLE_NAME, 
            REFERENCED_COLUMN_NAME
        FROM 
            INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
        WHERE 
            TABLE_NAME = 'tasks' 
            AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    
    $hasForeignKeys = false;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- {$row['COLUMN_NAME']} fait référence à {$row['REFERENCED_TABLE_NAME']}({$row['REFERENCED_COLUMN_NAME']})\n";
        $hasForeignKeys = true;
    }
    
    if (!$hasForeignKeys) {
        echo "Aucune contrainte de clé étrangère trouvée.\n";
    }
    
    // Vérifier les données de test
    echo "\n=== Données de test ===\n";
    $count = $pdo->query("SELECT COUNT(*) as count FROM tasks")->fetch(PDO::FETCH_ASSOC);
    echo "Nombre de tâches : " . $count['count'] . "\n";
    
    if ($count['count'] > 0) {
        $firstTask = $pdo->query("SELECT * FROM tasks LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        echo "\nPremière tâche :\n";
        print_r($firstTask);
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
}
?>
