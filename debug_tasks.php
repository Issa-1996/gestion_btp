<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier si la table tasks existe
    $tableExists = $pdo->query("SHOW TABLES LIKE 'tasks'")->rowCount() > 0;
    echo "Table 'tasks' existe : " . ($tableExists ? 'Oui' : 'Non') . "<br>\n";
    
    if ($tableExists) {
        // Afficher la structure de la table
        echo "<h3>Structure de la table 'tasks' :</h3>\n";
        $stmt = $pdo->query("DESCRIBE tasks");
        echo "<table border='1'>";
        echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Clé</th><th>Défaut</th><th>Extra</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
            echo "<td>" . ($row['Extra'] ?? '') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Vérifier les contraintes de clé étrangère
        echo "<h3>Contraintes de clé étrangère :</h3>\n";
        $stmt = $pdo->query("
            SELECT 
                TABLE_NAME, COLUMN_NAME, CONSTRAINT_NAME, 
                REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
            FROM 
                INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
            WHERE 
                TABLE_NAME = 'tasks' 
                AND REFERENCED_TABLE_NAME IS NOT NULL
        ");
        
        $hasForeignKeys = false;
        echo "<table border='1'>";
        echo "<tr><th>Colonne</th><th>Contrainte</th><th>Table référencée</th><th>Colonne référencée</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['COLUMN_NAME'] . "</td>";
            echo "<td>" . $row['CONSTRAINT_NAME'] . "</td>";
            echo "<td>" . $row['REFERENCED_TABLE_NAME'] . "</td>";
            echo "<td>" . $row['REFERENCED_COLUMN_NAME'] . "</td>";
            echo "</tr>";
            $hasForeignKeys = true;
        }
        echo "</table>";
        
        if (!$hasForeignKeys) {
            echo "Aucune contrainte de clé étrangère trouvée.<br>\n";
        }
    }
    
    // Vérifier les données dans les tables liées
    echo "<h3>Données dans les tables liées :</h3>\n";
    
    // Vérifier la table users
    $usersCount = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch(PDO::FETCH_ASSOC);
    echo "Nombre d'utilisateurs : " . $usersCount['count'] . "<br>\n";
    
    // Vérifier la table projets
    $projetsCount = $pdo->query("SELECT COUNT(*) as count FROM projets")->fetch(PDO::FETCH_ASSOC);
    echo "Nombre de projets : " . $projetsCount['count'] . "<br>\n";
    
} catch (PDOException $e) {
    echo "<div style='color:red;'>Erreur PDO : " . $e->getMessage() . "</div>\n";
    echo "<div>Code d'erreur : " . $e->getCode() . "</div>\n";
    echo "<div>Fichier : " . $e->getFile() . "</div>\n";
    echo "<div>Ligne : " . $e->getLine() . "</div>\n";
}
?>
