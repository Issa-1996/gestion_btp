<?php
require_once __DIR__ . '/config/init.php';

try {
    // Fonction pour afficher une ligne de la structure
    function printColumn($name, $type, $null, $key, $default, $extra) {
        echo str_pad($name, 20) . " | " . 
             str_pad($type, 20) . " | " . 
             str_pad($null, 4) . " | " .
             str_pad($key, 3) . " | " .
             str_pad($default ?? 'NULL', 10) . " | " .
             $extra . "\n";
    }

    // Vérifier si la table materiaux existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'materiaux'");
    if ($stmt->rowCount() === 0) {
        die("La table 'materiaux' n'existe pas dans la base de données.\n");
    }

    // Afficher la structure de la table materiaux
    echo "=== Structure de la table materiaux ===\n";
    printColumn('Champ', 'Type', 'Null', 'Key', 'Default', 'Extra');
    echo str_repeat("-", 80) . "\n";
    
    $stmt = $pdo->query("SHOW COLUMNS FROM materiaux");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        printColumn(
            $row['Field'],
            $row['Type'],
            $row['Null'],
            $row['Key'],
            $row['Default'],
            $row['Extra']
        );
    }
    
    // Vérifier les contraintes de clé étrangère
    echo "\n=== Contraintes de clé étrangère ===\n";
    $stmt = $pdo->query("
        SELECT 
            TABLE_NAME, COLUMN_NAME, 
            REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
        FROM 
            INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE 
            TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'materiaux'
            AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    
    $hasForeignKeys = false;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $hasForeignKeys = true;
        echo "- {$row['COLUMN_NAME']} fait référence à {$row['REFERENCED_TABLE_NAME']}({$row['REFERENCED_COLUMN_NAME']})\n";
    }
    
    if (!$hasForeignKeys) {
        echo "Aucune contrainte de clé étrangère trouvée.\n";
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
