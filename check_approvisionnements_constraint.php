<?php
// Configuration de base
define('DB_HOST', 'localhost');
define('DB_NAME', 'btp_management');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    // Connexion à la base de données
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Vérifier si la table approvisionnements existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'approvisionnements'");
    if ($stmt->rowCount() === 0) {
        die("La table 'approvisionnements' n'existe pas dans la base de données.\n");
    }

    // Afficher la structure de la table
    echo "=== Structure de la table 'approvisionnements' ===\n\n";
    
    // Afficher les colonnes
    $columns = $pdo->query("DESCRIBE approvisionnements")->fetchAll();
    echo "Colonnes:\n";
    echo str_pad("Champ", 25) . str_pad("Type", 20) . str_pad("Null", 8) . str_pad("Clé", 10) . "Default\n";
    echo str_repeat("-", 70) . "\n";
    
    foreach ($columns as $col) {
        echo str_pad($col['Field'], 25) . 
             str_pad($col['Type'], 20) . 
             str_pad($col['Null'], 8) . 
             str_pad($col['Key'], 10) . 
             $col['Default'] . "\n";
    }

    // Afficher les contraintes de clé étrangère
    $fks = $pdo->query("
        SELECT 
            TABLE_NAME,
            COLUMN_NAME,
            CONSTRAINT_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM 
            INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE 
            TABLE_SCHEMA = DATABASE() AND 
            TABLE_NAME = 'approvisionnements' AND
            REFERENCED_TABLE_NAME IS NOT NULL
    ")->fetchAll();

    echo "\nContraintes de clé étrangère:\n";
    if (!empty($fks)) {
        foreach ($fks as $fk) {
            echo "- {$fk['COLUMN_NAME']} fait référence à {$fk['REFERENCED_TABLE_NAME']}({$fk['REFERENCED_COLUMN_NAME']})\n";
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
        
        // Afficher le contenu de la table suppliers
        $suppliers = $pdo->query("SELECT * FROM suppliers LIMIT 5")->fetchAll();
        if (!empty($suppliers)) {
            echo "\nContenu de la table 'suppliers' (5 premiers enregistrements):\n";
            print_r($suppliers);
        }
    }

    // Vérifier si la table fournisseurs existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'fournisseurs'");
    if ($stmt->rowCount() > 0) {
        echo "\nATTENTION: La table 'fournisseurs' existe dans la base de données.\n";
        
        // Afficher le contenu de la table fournisseurs
        $fournisseurs = $pdo->query("SELECT * FROM fournisseurs LIMIT 5")->fetchAll();
        if (!empty($fournisseurs)) {
            echo "\nContenu de la table 'fournisseurs' (5 premiers enregistrements):\n";
            print_r($fournisseurs);
        }
    }

} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage() . "\n");
}
