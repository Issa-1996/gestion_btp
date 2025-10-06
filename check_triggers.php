<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Vérification des déclencheurs (triggers) sur la table employes</h2>";

try {
    // Connexion à la base de données
    $host = 'localhost';
    $dbname = 'btp_management';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    echo "<div style='color:green;'>Connexion à la base de données réussie.</div>";
    
    // Vérifier les triggers sur la table employes
    $stmt = $pdo->query("SHOW TRIGGERS WHERE `Table` = 'employes'");
    $triggers = $stmt->fetchAll();
    
    if (empty($triggers)) {
        echo "<p>Aucun trigger trouvé pour la table 'employes'.</p>";
    } else {
        echo "<h3>Triggers sur la table 'employes' :</h3>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Nom</th><th>Événement</th><th>Action</th><th>Définition</th></tr>";
        
        foreach ($triggers as $trigger) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($trigger['Trigger']) . "</td>";
            echo "<td>" . htmlspecialchars($trigger['Event']) . "</td>";
            echo "<td>" . htmlspecialchars($trigger['Timing'] . ' ' . $trigger['Event']) . "</td>";
            echo "<td><pre>" . htmlspecialchars($trigger['Statement']) . "</pre></td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
    
    // Vérifier les contraintes de clé étrangère
    echo "<h3>Contraintes de clé étrangère sur la table 'employes' :</h3>";
    
    $stmt = $pdo->query("
        SELECT 
            TABLE_NAME, COLUMN_NAME, CONSTRAINT_NAME, 
            REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
        FROM 
            INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
        WHERE 
            REFERENCED_TABLE_SCHEMA = DATABASE()
            AND REFERENCED_TABLE_NAME = 'employes'
            AND REFERENCED_COLUMN_NAME IS NOT NULL
    ");
    
    $foreignKeys = $stmt->fetchAll();
    
    if (empty($foreignKeys)) {
        echo "<p>Aucune contrainte de clé étrangère référençant la table 'employes'.</p>";
    } else {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Table</th><th>Colonne</th><th>Contrainte</th><th>Table référencée</th><th>Colonne référencée</th></tr>";
        
        foreach ($foreignKeys as $fk) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($fk['TABLE_NAME']) . "</td>";
            echo "<td>" . htmlspecialchars($fk['COLUMN_NAME']) . "</td>";
            echo "<td>" . htmlspecialchars($fk['CONSTRAINT_NAME']) . "</td>";
            echo "<td>" . htmlspecialchars($fk['REFERENCED_TABLE_NAME']) . "</td>";
            echo "<td>" . htmlspecialchars($fk['REFERENCED_COLUMN_NAME']) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
    
} catch (PDOException $e) {
    echo "<div style='color:red;'>Erreur : " . $e->getMessage() . "</div>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
