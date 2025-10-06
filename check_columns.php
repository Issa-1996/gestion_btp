<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier les colonnes de la table materiaux
    $stmt = $pdo->query("SHOW COLUMNS FROM materiaux");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Colonnes de la table materiaux :\n";
    foreach ($columns as $column) {
        echo "- " . $column['Field'] . " (" . $column['Type'] . ") " . 
             ($column['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . 
             (!empty($column['Default']) ? " DEFAULT '" . $column['Default'] . "'" : '') . 
             "\n";
    }
    
    // Vérifier si la colonne created_by existe
    $has_created_by = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'created_by') {
            $has_created_by = true;
            break;
        }
    }
    
    echo "\nLa colonne 'created_by' existe : " . ($has_created_by ? 'Oui' : 'Non') . "\n";
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
