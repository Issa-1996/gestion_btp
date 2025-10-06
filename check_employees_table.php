<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Vérification détaillée de la table employes</h2>";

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
    
    // 1. Vérifier si la table existe
    $tableExists = $pdo->query("SHOW TABLES LIKE 'employes'")->rowCount() > 0;
    
    if (!$tableExists) {
        die("<div style='color:red;'>La table 'employes' n'existe pas dans la base de données.</div>");
    }
    
    // 2. Afficher la structure complète de la table
    echo "<h3>1. Structure de la table 'employes' :</h3>";
    
    $stmt = $pdo->query("DESCRIBE employes");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Clé</th><th>Défaut</th><th>Extra</th></tr>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($column['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Key']) . "</td>";
        echo "<td>" . (is_null($column['Default']) ? 'NULL' : htmlspecialchars($column['Default'])) . "</td>";
        echo "<td>" . htmlspecialchars($column['Extra']) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // 3. Afficher les contraintes d'index uniques
    echo "<h3>2. Index et contraintes :</h3>";
    
    $stmt = $pdo->query("SHOW INDEX FROM employes");
    $indexes = $stmt->fetchAll();
    
    if (empty($indexes)) {
        echo "<p>Aucun index ou contrainte trouvé.</p>";
    } else {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Nom</th><th>Colonne</th><th>Type</th><th>Unique</th><th>Cardinalité</th></tr>";
        
        foreach ($indexes as $index) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($index['Key_name']) . "</td>";
            echo "<td>" . htmlspecialchars($index['Column_name']) . "</td>";
            echo "<td>" . ($index['Non_unique'] ? 'INDEX' : 'UNIQUE') . "</td>";
            echo "<td>" . ($index['Non_unique'] ? 'Non' : 'Oui') . "</td>";
            echo "<td>" . ($index['Cardinality'] ?? 'N/A') . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
    
    // 4. Tester l'insertion d'un enregistrement
    echo "<h3>3. Test d'insertion :</h3>";
    
    try {
        // Données de test
        $testData = [
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test.user.' . time() . '@example.com', // Email unique
            'telephone' => '0123456789',
            'adresse' => '123 Test St',
            'code_postal' => '75000',
            'ville' => 'Paris',
            'pays' => 'France',
            'date_naissance' => '1990-01-01',
            'lieu_naissance' => 'Paris',
            'numero_secu' => '1' . str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT), // Numéro de sécu unique
            'poste' => 'Testeur',
            'date_embauche' => date('Y-m-d'),
            'salaire' => 30000.00,
            'statut' => 'CDD'
        ];
        
        // Préparation de la requête
        $sql = "INSERT INTO employes (" . implode(', ', array_keys($testData)) . 
               ") VALUES (:" . implode(', :', array_keys($testData)) . ")";
        
        echo "<h4>Requête d'insertion :</h4>";
        echo "<pre>" . htmlspecialchars($sql) . "</pre>";
        
        echo "<h4>Données :</h4>";
        echo "<pre>" . print_r($testData, true) . "</pre>";
        
        // Exécution de la requête
        $pdo->beginTransaction();
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute($testData);
        
        if ($result === false) {
            throw new Exception("L'insertion a échoué sans message d'erreur.");
        }
        
        $lastInsertId = $pdo->lastInsertId();
        $pdo->commit();
        
        echo "<div style='color:green; font-weight:bold;'>Insertion réussie ! ID : $lastInsertId</div>";
        
        // Vérifier que l'enregistrement existe bien
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM employes WHERE id = ?");
        $stmt->execute([$lastInsertId]);
        $exists = $stmt->fetchColumn() > 0;
        
        if ($exists) {
            echo "<div style='color:green;'>L'enregistrement a bien été ajouté à la base de données.</div>";
            
            // Supprimer l'enregistrement de test
            $pdo->exec("DELETE FROM employes WHERE id = $lastInsertId");
            echo "<div>Enregistrement de test supprimé.</div>";
        } else {
            echo "<div style='color:red;'>Erreur : L'enregistrement n'a pas été trouvé après l'insertion.</div>";
        }
        
    } catch (Exception $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        echo "<div style='color:red; font-weight:bold;'>ERREUR : " . $e->getMessage() . "</div>";
        
        if ($e instanceof PDOException) {
            echo "<h4>Détails de l'erreur PDO :</h4>";
            echo "<pre>Code : " . $e->getCode() . "
Message : " . $e->getMessage() . "

Infos complètes : " . print_r($e->errorInfo, true) . "</pre>";
        }
    }
    
    // 5. Vérifier les triggers
    echo "<h3>4. Vérification des triggers :</h3>";
    
    $stmt = $pdo->query("SHOW TRIGGERS WHERE `Table` = 'employes'");
    $triggers = $stmt->fetchAll();
    
    if (empty($triggers)) {
        echo "<p>Aucun trigger trouvé pour la table 'employes'.</p>";
    } else {
        echo "<p>Attention : Des triggers sont définis sur cette table et pourraient affecter les opérations d'insertion.</p>";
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
    
} catch (PDOException $e) {
    echo "<div style='color:red; font-weight:bold;'>Erreur de connexion : " . $e->getMessage() . "</div>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
