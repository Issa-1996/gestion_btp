<?php
// Configuration de la connexion à la base de données
$host = 'localhost';
$dbname = 'btp_management';
$username = 'root';
$password = '';

// Création de la connexion PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Vérifier si la table existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'employes'");
    
    if ($stmt->rowCount() > 0) {
        echo "La table 'employes' existe.\n\n";
        
        // Afficher les colonnes
        $stmt = $pdo->query("SHOW COLUMNS FROM employes");
        echo "Structure de la table 'employes' :\n";
        echo str_pad("Champ", 20) . str_pad("Type", 20) . str_pad("Null", 10) . str_pad("Clé", 10) . "\n";
        echo str_repeat("-", 60) . "\n";
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo str_pad($row['Field'], 20) . 
                 str_pad($row['Type'], 20) . 
                 str_pad($row['Null'], 10) . 
                 str_pad($row['Key'], 10) . "\n";
        }
    } else {
        echo "La table 'employes' n'existe pas.\n";
    }
    
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage() . "\n";
}
?>
