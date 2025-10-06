<?php
require_once __DIR__ . '/config/init.php';

echo "<h2>Vérification des tables</h2>";

function checkTable($pdo, $tableName) {
    echo "<h3>Table: $tableName</h3>";
    
    try {
        // Vérifier si la table existe
        $stmt = $pdo->query("SHOW TABLES LIKE '$tableName'");
        
        if ($stmt->rowCount() === 0) {
            echo "<div class='alert alert-danger'>La table '$tableName' n'existe pas.</div>";
            return;
        }
        
        // Afficher la structure de la table
        $structure = $pdo->query("DESCRIBE $tableName")->fetchAll(PDO::FETCH_ASSOC);
        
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
        
        // Afficher un échantillon de données (max 3 lignes)
        echo "<h4>Données d'exemple :</h4>";
        try {
            $data = $pdo->query("SELECT * FROM $tableName LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($data)) {
                echo "<pre>" . htmlspecialchars(print_r($data, true)) . "</pre>";
            } else {
                echo "<div class='alert alert-warning'>La table est vide.</div>";
            }
        } catch (Exception $e) {
            echo "<div class='alert alert-warning'>Impossible de récupérer les données: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
        
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Erreur: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    echo "<hr>";
}

// Vérifier les tables nécessaires
$tables = ['categories', 'projets', 'supplies', 'depenses'];

foreach ($tables as $table) {
    checkTable($pdo, $table);
}

echo "<div class='mt-3'>";
echo "<a href='/btp/modules/depenses/' class='btn btn-primary'>Retour au module des dépenses</a>";
echo "</div>";

// Inclure le pied de page
include __DIR__ . '/templates/footer.php';
?>
