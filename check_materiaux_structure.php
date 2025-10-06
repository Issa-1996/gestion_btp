<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier si la table materiaux existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'materiaux'");
    if ($stmt->rowCount() === 0) {
        die("La table 'materiaux' n'existe pas dans la base de données.\n");
    }
    
    // Afficher la structure de la table
    echo "=== Structure de la table materiaux ===\n";
    $stmt = $pdo->query("DESCRIBE materiaux");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ") " . 
             ($row['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . 
             (!empty($row['Default']) ? " DEFAULT '" . $row['Default'] . "'" : '') . 
             "\n";
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
