<?php
require_once __DIR__ . '/config/init.php';

echo "<h2>Vérification de la structure de la table 'depenses'</h2>";

try {
    // Vérifier si la table existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'depenses'");
    
    if ($stmt->rowCount() === 0) {
        echo "<div class='alert alert-danger'>La table 'depenses' n'existe pas.</div>";
    } else {
        // Afficher la structure de la table
        echo "<h3>Structure de la table 'depenses'</h3>";
        $structure = $pdo->query("DESCRIBE depenses")->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table class='table table-bordered table-striped'>";
        echo "<thead><tr><th>Champ</th><th>Type</th><th>Null</th><th>Clé</th><th>Valeur par défaut</th><th>Extra</th></tr></thead>";
        echo "<tbody>";
        foreach ($structure as $col) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($col['Field']) . "</td>";
            echo "<td>" . htmlspecialchars($col['Type']) . "</td>";
            echo "<td>" . htmlspecialchars($col['Null']) . "</td>";
            echo "<td>" . htmlspecialchars($col['Key']) . "</td>";
            echo "<td>" . htmlspecialchars($col['Default'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($col['Extra']) . "</td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
        
        // Afficher les contraintes de clé étrangère
        echo "<h3>Contraintes de clé étrangère</h3>";
        $foreignKeys = $pdo->query("
            SELECT 
                TABLE_NAME, COLUMN_NAME, 
                CONSTRAINT_NAME, 
                REFERENCED_TABLE_NAME, 
                REFERENCED_COLUMN_NAME
            FROM 
                INFORMATION_SCHEMA.KEY_COLUMN_USAGE
            WHERE 
                TABLE_SCHEMA = 'btp' 
                AND TABLE_NAME = 'depenses'
                AND REFERENCED_TABLE_NAME IS NOT NULL
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($foreignKeys) > 0) {
            echo "<table class='table table-bordered table-striped'>";
            echo "<thead><tr><th>Colonne</th><th>Contrainte</th><th>Table référencée</th><th>Colonne référencée</th></tr></thead>";
            echo "<tbody>";
            foreach ($foreignKeys as $fk) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fk['COLUMN_NAME']) . "</td>";
                echo "<td>" . htmlspecialchars($fk['CONSTRAINT_NAME']) . "</td>";
                echo "<td>" . htmlspecialchars($fk['REFERENCED_TABLE_NAME']) . "</td>";
                echo "<td>" . htmlspecialchars($fk['REFERENCED_COLUMN_NAME']) . "</td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<div class='alert alert-warning'>Aucune contrainte de clé étrangère trouvée pour cette table.</div>";
        }
    }
    
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Erreur: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "<div class='mt-3'>";
echo "<a href='/btp/modules/depenses/' class='btn btn-primary'>Retour au module des dépenses</a>";
echo "</div>";

// Inclure le pied de page
include __DIR__ . '/templates/footer.php';
?>
