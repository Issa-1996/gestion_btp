<?php
require_once __DIR__ . '/config/init.php';

echo "=== Vérification de la structure de la table approvisionnements ===\n";

try {
    // Vérifier si la table approvisionnements existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'approvisionnements'");
    if ($stmt->rowCount() === 0) {
        die("La table 'approvisionnements' n'existe pas dans la base de données.\n");
    }

    // Afficher la structure de la table
    $stmt = $pdo->query("DESCRIBE approvisionnements");
    echo "\nStructure de la table 'approvisionnements':\n";
    echo str_pad("Champ", 25) . str_pad("Type", 20) . str_pad("Null", 8) . str_pad("Clé", 10) . "Default\n";
    echo str_repeat("-", 70) . "\n";
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo str_pad($row['Field'], 25) . 
             str_pad($row['Type'], 20) . 
             str_pad($row['Null'], 8) . 
             str_pad($row['Key'], 10) . 
             $row['Default'] . "\n";
    }

    // Afficher les contraintes de clé étrangère
    $stmt = $pdo->query("
        SELECT 
            TABLE_NAME,
            COLUMN_NAME,
            CONSTRAINT_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM 
            INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE 
            TABLE_SCHEMA = 'btp_management' AND 
            TABLE_NAME = 'approvisionnements' AND
            REFERENCED_TABLE_NAME IS NOT NULL
    ");

    echo "\nContraintes de clé étrangère:\n";
    if ($stmt->rowCount() > 0) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "- {$row['COLUMN_NAME']} fait référence à {$row['REFERENCED_TABLE_NAME']}({$row['REFERENCED_COLUMN_NAME']})\n";
        }
    } else {
        echo "Aucune contrainte de clé étrangère trouvée.\n";
    }

    // Vérifier si la table suppliers existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'suppliers'");
    if ($stmt->rowCount() === 0) {
        echo "\nATTENTION: La table 'suppliers' n'existe pas dans la base de données.\n";
    } else {
        echo "\nLa table 'suppliers' existe.\n";
    }

    // Vérifier si la table fournisseurs existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'fournisseurs'");
    if ($stmt->rowCount() > 0) {
        echo "\nATTENTION: La table 'fournisseurs' existe dans la base de données.\n";
    }

} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage() . "\n");
}

echo "\nVérification terminée.\n";
