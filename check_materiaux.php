<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier si la table materiaux existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'materiaux'");
    $tableExists = $stmt->rowCount() > 0;
    
    if (!$tableExists) {
        die("La table 'materiaux' n'existe pas dans la base de données.\n");
    }
    
    // Afficher la structure de la table
    echo "=== Structure de la table materiaux ===\n";
    $stmt = $pdo->query("DESCRIBE materiaux");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ") " . 
             ($row['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . 
             (!empty($row['Default']) ? " DEFAULT '" . $row['Default'] . "'" : '') . 
             (!empty($row['Extra']) ? " " . $row['Extra'] : '') . "\n";
    }
    
    // Vérifier si la colonne created_by existe
    $has_created_by = false;
    $stmt = $pdo->query("SHOW COLUMNS FROM materiaux LIKE 'created_by'");
    $has_created_by = $stmt->rowCount() > 0;
    
    echo "\nLa colonne 'created_by' existe : " . ($has_created_by ? 'Oui' : 'Non') . "\n";
    
    // Afficher les premières lignes de la table (si elle n'est pas vide)
    $stmt = $pdo->query("SELECT * FROM materiaux LIMIT 3");
    $sampleData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($sampleData)) {
        echo "\n=== Exemple de données (max 3 lignes) ===\n";
        print_r($sampleData);
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
