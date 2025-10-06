<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier la structure de la table materiaux
    $sql = "SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA 
            FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'materiaux'";
    
    $stmt = $pdo->query($sql);
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Structure de la table materiaux :\n\n";
    echo str_pad("Colonne", 20) . " | " . 
         str_pad("Type", 20) . " | " . 
         str_pad('Nullable', 8) . " | " .
         str_pad('Default', 15) . " | " .
         "Extra\n";
    echo str_repeat("-", 80) . "\n";
    
    foreach ($columns as $column) {
        echo str_pad($column['COLUMN_NAME'], 20) . " | " . 
             str_pad($column['COLUMN_TYPE'], 20) . " | " . 
             str_pad($column['IS_NULLABLE'], 8) . " | " .
             str_pad($column['COLUMN_DEFAULT'] ?? 'NULL', 15) . " | " .
             $column['EXTRA'] . "\n";
    }
    
    // Vérifier si la colonne created_by existe
    $has_created_by = false;
    foreach ($columns as $column) {
        if ($column['COLUMN_NAME'] === 'created_by') {
            $has_created_by = true;
            break;
        }
    }
    
    echo "\nLa colonne 'created_by' existe : " . ($has_created_by ? 'Oui' : 'Non') . "\n";
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
