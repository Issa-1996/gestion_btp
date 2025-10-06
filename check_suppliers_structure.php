<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier si la table suppliers existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'suppliers'");
    if ($stmt->rowCount() === 0) {
        die("La table 'suppliers' n'existe pas dans la base de données.\n");
    }
    
    // Afficher la structure de la table suppliers
    echo "=== Structure de la table suppliers ===\n";
    $stmt = $pdo->query("DESCRIBE suppliers");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ") " . 
             ($row['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . 
             (!empty($row['Default']) ? " DEFAULT '" . $row['Default'] . "'" : '') . 
             "\n";
    }
    
    // Vérifier si la colonne 'nom' existe
    $stmt = $pdo->query("SHOW COLUMNS FROM suppliers LIKE 'nom'");
    if ($stmt->rowCount() === 0) {
        echo "\nATTENTION : La colonne 'nom' n'existe pas dans la table 'suppliers'.\n";
        
        // Vérifier quelles colonnes existent
        echo "\nColonnes disponibles dans la table 'suppliers' :\n";
        $stmt = $pdo->query("SHOW COLUMNS FROM suppliers");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "- " . $row['Field'] . "\n";
        }
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
