<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'btp_management';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    echo "<h2>Tables dans la base de données $dbname :</h2>";
    
    // Récupérer la liste des tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "Aucune table trouvée dans la base de données.";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>" . htmlspecialchars($table) . "</li>";
            
            // Afficher la structure de la table
            echo "<ul>";
            $columns = $pdo->query("DESCRIBE `$table`")->fetchAll();
            foreach ($columns as $column) {
                echo "<li>" . htmlspecialchars($column['Field']) . " - " . 
                     htmlspecialchars($column['Type']) . 
                     ($column['Key'] ? " (" . htmlspecialchars($column['Key']) . ")" : "") . 
                     "</li>";
            }
            echo "</ul>";
        }
        echo "</ul>";
    }
    
} catch (PDOException $e) {
    echo "<div style='color:red;'>Erreur : " . $e->getMessage() . "</div>";
}
?>
