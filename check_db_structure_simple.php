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
    
    // Récupérer toutes les tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($tables as $table) {
        echo "Table: $table\n";
        echo str_repeat("-", 50) . "\n";
        
        try {
            // Afficher les colonnes de la table
            $stmt = $pdo->query("DESCRIBE `$table`");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "- " . $row['Field'] . " (" . $row['Type'] . ") " . 
                     ($row['Null'] == 'NO' ? 'NOT NULL ' : '') . 
                     ($row['Key'] ? "[{$row['Key']}] " : '') . 
                     ($row['Default'] !== null ? "DEFAULT {$row['Default']} " : '') . 
                     $row['Extra'] . "\n";
            }
        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des colonnes : " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage() . "\n";
}
?>
