<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier si la table suppliers existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'suppliers'");
    if ($stmt->rowCount() === 0) {
        die("La table 'suppliers' n'existe pas dans la base de données.\n");
    }
    
    // Afficher la structure de la table
    echo "=== Structure de la table suppliers ===\n";
    $stmt = $pdo->query("DESCRIBE suppliers");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ") " . 
             ($row['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . 
             (!empty($row['Default']) ? " DEFAULT '" . $row['Default'] . "'" : '') . 
             "\n";
    }
    
    // Compter le nombre d'entrées
    $count = $pdo->query("SELECT COUNT(*) as count FROM suppliers")->fetch(PDO::FETCH_ASSOC);
    echo "\nNombre d'entrées dans la table 'suppliers' : " . $count['count'] . "\n";
    
    // Afficher les 5 premières entrées
    if ($count['count'] > 0) {
        echo "\n=== Exemple d'entrées ===\n";
        $stmt = $pdo->query("SELECT * FROM suppliers LIMIT 5");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            print_r($row);
            echo "\n";
        }
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
