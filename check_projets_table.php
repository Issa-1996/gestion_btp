<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier si la table projets existe
    $tableExists = $pdo->query("SHOW TABLES LIKE 'projets'")->rowCount() > 0;
    echo "Table 'projets' existe : " . ($tableExists ? 'Oui' : 'Non') . "<br>\n";
    
    if ($tableExists) {
        // Afficher la structure de la table
        echo "<h3>Structure de la table 'projets' :</h3>\n";
        $stmt = $pdo->query("DESCRIBE projets");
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
        
        // Afficher quelques données de test
        echo "<h3>Données de test :</h3>\n";
        $stmt = $pdo->query("SELECT * FROM projets LIMIT 5");
        echo "<table border='1'><tr>";
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // En-têtes de colonnes
            foreach (array_keys($row) as $col) {
                echo "<th>" . htmlspecialchars($col) . "</th>";
            }
            echo "</tr><tr>";
            // Première ligne de données
            foreach ($row as $value) {
                echo "<td>" . htmlspecialchars($value) . "&nbsp;</td>";
            }
        } else {
            echo "<td>Aucune donnée trouvée dans la table projets</td>";
        }
        echo "</tr></table>";
    }
    
} catch (PDOException $e) {
    echo "<div style='color:red;'>Erreur : " . $e->getMessage() . "</div><br>\n";
    echo "<div>Code d'erreur : " . $e->getCode() . "</div><br>\n";
    echo "<div>Fichier : " . $e->getFile() . "</div><br>\n";
    echo "<div>Ligne : " . $e->getLine() . "</div><br>\n";
}
?>
