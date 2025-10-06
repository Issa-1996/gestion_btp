<?php
require_once __DIR__ . '/config/init.php';

echo "<h2>Vérification des colonnes des tables</h2>";

function checkTableColumns($pdo, $tableName) {
    echo "<h3>Table: $tableName</h3>";
    
    try {
        // Vérifier si la table existe
        $stmt = $pdo->query("SHOW TABLES LIKE '$tableName'");
        
        if ($stmt->rowCount() === 0) {
            echo "<div class='alert alert-danger'>La table '$tableName' n'existe pas.</div>";
            return;
        }
        
        // Vérifier les colonnes existantes
        $columns = [];
        $result = $pdo->query("SHOW COLUMNS FROM $tableName");
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $columns[] = $row['Field'];
        }
        
        echo "<p>Colonnes existantes: " . implode(', ', $columns) . "</p>";
        
        // Vérifier les colonnes nécessaires
        $requiredColumns = [];
        $missingColumns = [];
        
        switch ($tableName) {
            case 'categories':
                $requiredColumns = ['id', 'nom', 'description'];
                break;
            case 'projets':
                $requiredColumns = ['id', 'nom', 'statut'];
                break;
            case 'supplies':
                $requiredColumns = ['id', 'name'];
                break;
            case 'depenses':
                $requiredColumns = ['id', 'date_depense', 'montant', 'description', 'categorie_id', 'projet_id', 'fournisseur_id'];
                break;
        }
        
        foreach ($requiredColumns as $col) {
            if (!in_array($col, $columns)) {
                $missingColumns[] = $col;
            }
        }
        
        if (!empty($missingColumns)) {
            echo "<div class='alert alert-warning'>Colonnes manquantes: " . implode(', ', $missingColumns) . "</div>";
            
            // Proposer la requête d'ajout des colonnes manquantes
            $alterQueries = [];
            foreach ($missingColumns as $col) {
                switch ($tableName) {
                    case 'categories':
                        if ($col === 'nom') {
                            $alterQueries[] = "ALTER TABLE categories ADD COLUMN nom VARCHAR(100) NOT NULL AFTER id";
                        } elseif ($col === 'description') {
                            $alterQueries[] = "ALTER TABLE categories ADD COLUMN description TEXT DEFAULT NULL AFTER nom";
                        }
                        break;
                    case 'projets':
                        if ($col === 'nom') {
                            $alterQueries[] = "ALTER TABLE projets ADD COLUMN nom VARCHAR(100) NOT NULL AFTER id";
                        } elseif ($col === 'statut') {
                            $alterQueries[] = "ALTER TABLE projets ADD COLUMN statut ENUM('en_cours', 'termine', 'en_attente') DEFAULT 'en_attente' AFTER nom";
                        }
                        break;
                }
            }
            
            if (!empty($alterQueries)) {
                echo "<h4>Requêtes pour ajouter les colonnes manquantes :</h4>";
                foreach ($alterQueries as $query) {
                    echo "<pre>" . htmlspecialchars($query) . ";</pre>";
                }
                
                if (isset($_GET['fix_columns']) && $_GET['fix_columns'] === '1') {
                    try {
                        $pdo->beginTransaction();
                        foreach ($alterQueries as $query) {
                            $pdo->exec($query);
                        }
                        $pdo->commit();
                        echo "<div class='alert alert-success'>Les colonnes ont été ajoutées avec succès.</div>";
                        echo "<meta http-equiv='refresh' content='2;url=" . $_SERVER['PHP_SELF'] . "'>";
                    } catch (PDOException $e) {
                        $pdo->rollBack();
                        echo "<div class='alert alert-danger'>Erreur lors de l'ajout des colonnes: " . htmlspecialchars($e->getMessage()) . "</div>";
                    }
                } else {
                    echo "<a href='?fix_columns=1' class='btn btn-primary'>Ajouter les colonnes manquantes</a>";
                }
            }
        } else {
            echo "<div class='alert alert-success'>Toutes les colonnes nécessaires sont présentes.</div>";
        }
        
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Erreur: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    echo "<hr>";
}

// Vérifier les tables nécessaires
$tables = ['categories', 'projets', 'supplies', 'depenses'];

foreach ($tables as $table) {
    checkTableColumns($pdo, $table);
}

echo "<div class='mt-3'>";
echo "<a href='/btp/modules/depenses/' class='btn btn-primary'>Retour au module des dépenses</a>";
echo "</div>";

// Inclure le pied de page
include __DIR__ . '/templates/footer.php';
?>
