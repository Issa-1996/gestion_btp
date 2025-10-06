<?php
require_once __DIR__ . '/config/init.php';

echo "<h2>Vérification de la structure de la table 'depenses'</h2>";

try {
    // Vérifier si la table existe
    $tables = $pdo->query("SHOW TABLES LIKE 'depenses'")->fetchAll();
    
    if (count($tables) === 0) {
        echo "<div class='alert alert-danger'>La table 'depenses' n'existe pas.</div>";
        
        // Proposer la requête de création
        $createTableSQL = "
        CREATE TABLE IF NOT EXISTS `depenses` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `date_depense` date NOT NULL,
            `montant` decimal(10,2) NOT NULL,
            `description` text NOT NULL,
            `categorie_id` int(11) DEFAULT NULL,
            `projet_id` int(11) DEFAULT NULL,
            `fournisseur_id` int(11) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (`id`),
            KEY `fk_depense_categorie` (`categorie_id`),
            KEY `fk_depense_projet` (`projet_id`),
            KEY `fk_depense_fournisseur` (`fournisseur_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        
        -- Ajout des contraintes de clé étrangère
        ALTER TABLE `depenses`
        ADD CONSTRAINT `fk_depense_categorie` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
        ADD CONSTRAINT `fk_depense_fournisseur` FOREIGN KEY (`fournisseur_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
        ADD CONSTRAINT `fk_depense_projet` FOREIGN KEY (`projet_id`) REFERENCES `projets` (`id`) ON DELETE SET NULL;
        ";
        
        echo "<h3>Création de la table</h3>";
        echo "<pre>" . htmlspecialchars($createTableSQL) . "</pre>";
        
        if (isset($_GET['create_table']) && $_GET['create_table'] === '1') {
            try {
                // Créer la table
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS `depenses` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `date_depense` date NOT NULL,
                        `montant` decimal(10,2) NOT NULL,
                        `description` text NOT NULL,
                        `categorie_id` int(11) DEFAULT NULL,
                        `projet_id` int(11) DEFAULT NULL,
                        `fournisseur_id` int(11) DEFAULT NULL,
                        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                        `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                        PRIMARY KEY (`id`),
                        KEY `fk_depense_categorie` (`categorie_id`),
                        KEY `fk_depense_projet` (`projet_id`),
                        KEY `fk_depense_fournisseur` (`fournisseur_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
                ");
                
                // Ajouter les contraintes de clé étrangère
                $pdo->exec("
                    ALTER TABLE `depenses`
                    ADD CONSTRAINT `fk_depense_categorie` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
                    ADD CONSTRAINT `fk_depense_fournisseur` FOREIGN KEY (`fournisseur_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
                    ADD CONSTRAINT `fk_depense_projet` FOREIGN KEY (`projet_id`) REFERENCES `projets` (`id`) ON DELETE SET NULL;
                ");
                
                echo "<div class='alert alert-success'>La table 'depenses' a été créée avec succès.</div>";
                echo "<meta http-equiv='refresh' content='2;url=" . $_SERVER['PHP_SELF'] . "'>";
                
            } catch (PDOException $e) {
                echo "<div class='alert alert-danger'>Erreur lors de la création de la table: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        } else {
            echo "<a href='?create_table=1' class='btn btn-primary'>Créer la table 'depenses'</a>";
        }
        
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
        
        // Vérifier les contraintes de clé étrangère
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
echo "<a href='check_depenses_tables.php' class='btn btn-secondary'>Vérifier toutes les tables</a> ";
echo "<a href='/btp/modules/depenses/' class='btn btn-primary'>Retour au module des dépenses</a>";
echo "</div>";

// Inclure le pied de page
include __DIR__ . '/templates/footer.php';
?>
