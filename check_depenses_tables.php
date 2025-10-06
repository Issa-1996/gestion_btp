<?php
require_once __DIR__ . '/config/init.php';

echo "<h2>Vérification des tables nécessaires pour le module Dépenses</h2>";

function checkTable($pdo, $tableName) {
    echo "<h3>Vérification de la table: $tableName</h3>";
    
    try {
        // Vérifier si la table existe
        $stmt = $pdo->query("SHOW TABLES LIKE '$tableName'");
        
        if ($stmt->rowCount() > 0) {
            echo "<div class='alert alert-success'>La table <strong>$tableName</strong> existe.</div>";
            
            // Afficher la structure de la table
            echo "<h4>Structure de la table $tableName :</h4>";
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
            
            // Afficher un échantillon de données (max 5 lignes)
            try {
                $data = $pdo->query("SELECT * FROM $tableName LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($data)) {
                    echo "<h4>Données d'exemple (5 premières lignes) :</h4>";
                    echo "<pre>" . print_r($data, true) . "</pre>";
                } else {
                    echo "<div class='alert alert-warning'>La table est vide.</div>";
                }
            } catch (Exception $e) {
                echo "<div class='alert alert-warning'>Impossible de récupérer les données: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
            
        } else {
            echo "<div class='alert alert-danger'>La table <strong>$tableName</strong> n'existe pas.</div>";
            
            // Proposer la requête de création si la table n'existe pas
            switch ($tableName) {
                case 'categories':
                    $sql = "CREATE TABLE IF NOT EXISTS `categories` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `nom` varchar(100) NOT NULL,
                        `description` text DEFAULT NULL,
                        `type` varchar(50) DEFAULT 'depense',
                        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                        `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                        PRIMARY KEY (`id`),
                        UNIQUE KEY `nom` (`nom`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
                    break;
                    
                case 'projets':
                    $sql = "CREATE TABLE IF NOT EXISTS `projets` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `nom` varchar(100) NOT NULL,
                        `description` text DEFAULT NULL,
                        `client_id` int(11) DEFAULT NULL,
                        `date_debut` date DEFAULT NULL,
                        `date_fin_prevue` date DEFAULT NULL,
                        `statut` enum('en_cours','termine','en_attente','annule') DEFAULT 'en_attente',
                        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                        `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                        PRIMARY KEY (`id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
                    break;
                    
                case 'suppliers':
                    $sql = "CREATE TABLE IF NOT EXISTS `suppliers` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `name` varchar(100) NOT NULL,
                        `email` varchar(100) DEFAULT NULL,
                        `phone` varchar(20) DEFAULT NULL,
                        `address` text DEFAULT NULL,
                        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                        `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                        PRIMARY KEY (`id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
                    break;
                    
                default:
                    $sql = "";
            }
            
            if (!empty($sql)) {
                echo "<h4>Requête de création :</h4>";
                echo "<pre>" . htmlspecialchars($sql) . "</pre>";
                
                if (isset($_GET['create_tables']) && $_GET['create_tables'] === '1') {
                    try {
                        $pdo->exec($sql);
                        echo "<div class='alert alert-success'>La table <strong>$tableName</strong> a été créée avec succès.</div>";
                        echo "<meta http-equiv='refresh' content='2;url=" . $_SERVER['PHP_SELF'] . "'>";
                    } catch (PDOException $e) {
                        echo "<div class='alert alert-danger'>Erreur lors de la création de la table: " . htmlspecialchars($e->getMessage()) . "</div>";
                    }
                } else {
                    echo "<a href='?create_tables=1' class='btn btn-primary'>Créer la table $tableName</a>";
                }
            }
        }
        
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Erreur lors de la vérification de la table $tableName: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    echo "<hr>";
}

// Vérifier les tables nécessaires pour le module Dépenses
$tables = ['categories', 'projets', 'suppliers', 'depenses'];

foreach ($tables as $table) {
    checkTable($pdo, $table);
}

// Ajouter un bouton pour forcer le rafraîchissement
echo "<a href='" . $_SERVER['PHP_SELF'] . "' class='btn btn-secondary'>Rafraîchir la page</a>";

// Ajouter un lien pour retourner à l'application
echo " <a href='/btp/' class='btn btn-primary'>Retour à l'application</a>";

// Inclure le pied de page
include __DIR__ . '/templates/footer.php';
?>
