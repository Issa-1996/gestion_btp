<?php
require_once __DIR__ . '/config/init.php';

echo "<h2>Vérification de la table 'supplies'</h2>";

try {
    // Vérifier si la table existe
    $tables = $pdo->query("SHOW TABLES LIKE 'supplies'")->fetchAll();
    
    if (count($tables) === 0) {
        echo "<div class='alert alert-danger'>La table 'supplies' n'existe pas.</div>";
        
        // Proposer la requête de création
        $createTableSQL = "
        CREATE TABLE IF NOT EXISTS `supplies` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(100) NOT NULL,
            `email` varchar(100) DEFAULT NULL,
            `phone` varchar(20) DEFAULT NULL,
            `address` text DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        ";
        
        echo "<h3>Création de la table</h3>";
        echo "<pre>" . htmlspecialchars($createTableSQL) . "</pre>";
        
        if (isset($_GET['create_table']) && $_GET['create_table'] === '1') {
            try {
                $pdo->exec($createTableSQL);
                echo "<div class='alert alert-success'>La table 'supplies' a été créée avec succès.</div>";
                echo "<meta http-equiv='refresh' content='2;url=" . $_SERVER['PHP_SELF'] . "'>";
            } catch (PDOException $e) {
                echo "<div class='alert alert-danger'>Erreur lors de la création de la table: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        } else {
            echo "<a href='?create_table=1' class='btn btn-primary'>Créer la table 'supplies'</a>";
        }
        
    } else {
        // Afficher la structure de la table
        echo "<h3>Structure de la table 'supplies'</h3>";
        $structure = $pdo->query("DESCRIBE supplies")->fetchAll(PDO::FETCH_ASSOC);
        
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
        
        // Afficher un échantillon de données
        $data = $pdo->query("SELECT * FROM supplies LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($data)) {
            echo "<h4>Données d'exemple (5 premières lignes) :</h4>";
            echo "<pre>" . print_r($data, true) . "</pre>";
        } else {
            echo "<div class='alert alert-warning'>La table est vide.</div>";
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
