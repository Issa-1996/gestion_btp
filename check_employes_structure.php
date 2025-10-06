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
    
    // Vérifier si la table employes existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'employes'");
    if ($stmt->rowCount() === 0) {
        die("La table 'employes' n'existe pas dans la base de données.\n");
    }
    
    // Afficher la structure de la table employes
    echo "Structure de la table 'employes' :\n";
    echo str_repeat("-", 100) . "\n";
    
    $stmt = $pdo->query("DESCRIBE employes");
    echo "| " . str_pad("Champ", 20) . " | " . str_pad("Type", 20) . " | " . 
         str_pad("Null", 5) . " | " . str_pad("Clé", 5) . " | " . 
         str_pad("Défaut", 10) . " | " . str_pad("Extra", 10) . " |\n";
    echo str_repeat("-", 100) . "\n";
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "| " . str_pad($row['Field'], 20) . " | " . 
             str_pad($row['Type'], 20) . " | " . 
             str_pad($row['Null'], 5) . " | " . 
             str_pad($row['Key'], 5) . " | " . 
             str_pad($row['Default'] ?? 'NULL', 10) . " | " . 
             str_pad($row['Extra'], 10) . " |\n";
    }
    
    echo str_repeat("-", 100) . "\n\n";
    
    // Vérifier les contraintes de la table
    echo "Contraintes de la table 'employes' :\n";
    echo str_repeat("-", 100) . "\n";
    
    $stmt = $pdo->query("SHOW CREATE TABLE employes");
    $createTable = $stmt->fetch(PDO::FETCH_ASSOC)['Create Table'];
    
    // Extraire les contraintes
    if (preg_match_all('/CONSTRAINT `(.*?)` (.*?)[,)]/s', $createTable, $matches)) {
        foreach ($matches[0] as $constraint) {
            echo "- " . $constraint . "\n";
        }
    } else {
        echo "Aucune contrainte trouvée.\n";
    }
    
    // Vérifier les index
    echo "\nIndex de la table 'employes' :\n";
    echo str_repeat("-", 100) . "\n";
    
    $stmt = $pdo->query("SHOW INDEX FROM employes");
    if ($stmt->rowCount() > 0) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "- Index: " . $row['Key_name'] . " (" . $row['Column_name'] . ")";
            if ($row['Non_unique'] == 0) {
                echo " [UNIQUE]";
            }
            echo "\n";
        }
    } else {
        echo "Aucun index trouvé.\n";
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}
?>
