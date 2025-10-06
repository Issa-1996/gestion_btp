<?php
// Configuration de la connexion à la base de données
$host = 'localhost';
$dbname = 'btp_management';
$username = 'root';
$password = '';

try {
    // Connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connexion à la base de données réussie.\n\n";
    
    // Vérifier les tables existantes
    $tables = [
        'users',
        'projets',
        'tasks',
        'materiaux',
        'categories',
        'suppliers',
        'employes',
        'clients',
        'expenses',
        'purchase_orders',
        'purchase_order_items',
        'settings'
    ];
    
    echo "Vérification des tables :\n";
    echo str_repeat("-", 80) . "\n";
    
    // Récupérer toutes les tables de la base de données
    $allTables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($tables as $table) {
        $exists = in_array($table, $allTables);
        
        echo sprintf("%-20s : %s\n", $table, $exists ? "✅ Existe" : "❌ Non trouvée");
        
        if ($exists) {
            try {
                // Afficher la structure de la table
                $stmt = $pdo->query("DESCRIBE `$table`");
                $columns = [];
                
                echo "  Colonnes :\n";
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $field = $row['Field'];
                    $type = $row['Type'];
                    $null = $row['Null'] == 'YES' ? 'NULL' : 'NOT NULL';
                    $key = $row['Key'] ? "({$row['Key']})" : '';
                    $default = $row['Default'] !== null ? "DEFAULT {$row['Default']}" : '';
                    $extra = $row['Extra'];
                    
                    echo sprintf("    - %-20s %-20s %-10s %-10s %-10s %s\n", 
                        $field, $type, $null, $key, $default, $extra);
                }
                echo "\n";
                
            } catch (PDOException $e) {
                echo "  Erreur lors de la récupération des colonnes : " . $e->getMessage() . "\n\n";
            }
        } else {
            echo "\n";
        }
    }
    
    // Afficher les tables qui ne sont pas dans notre liste
    $extraTables = array_diff($allTables, $tables);
    if (!empty($extraTables)) {
        echo "\nTables supplémentaires dans la base de données :\n";
        echo str_repeat("-", 80) . "\n";
        foreach ($extraTables as $table) {
            echo "- $table\n";
        }
    }
    
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
    
    // Afficher plus d'informations sur l'erreur
    echo "\nDétails de l'erreur :\n";
    print_r($e->errorInfo);
}
?>
