<?php
require_once __DIR__ . '/config/init.php';

// Vérifier si la table tasks existe
$stmt = $pdo->query("SHOW TABLES LIKE 'tasks'");
if ($stmt->rowCount() > 0) {
    echo "La table 'tasks' existe.\n";
    
    // Afficher la structure de la table
    echo "=== Structure de la table tasks ===\n";
    $stmt = $pdo->query("DESCRIBE tasks");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ") " . 
             ($row['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . 
             (!empty($row['Default']) ? " DEFAULT '" . $row['Default'] . "'" : '') . 
             "\n";
    }
    
    // Compter le nombre d'entrées
    $count = $pdo->query("SELECT COUNT(*) as count FROM tasks")->fetch(PDO::FETCH_ASSOC);
    echo "\nNombre d'entrées dans la table 'tasks' : " . $count['count'] . "\n";
    
} else {
    echo "La table 'tasks' n'existe pas dans la base de données.\n";
}
?>
