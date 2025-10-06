<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Vérification du schéma de la table employes</h2>";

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
    
    // Vérifier si la table existe
    $tableExists = $pdo->query("SHOW TABLES LIKE 'employes'")->rowCount() > 0;
    
    if (!$tableExists) {
        die("<div style='color:red;'>La table 'employes' n'existe pas dans la base de données.</div>");
    }
    
    // Afficher la structure de la table
    echo "<h3>Structure de la table 'employes' :</h3>";
    
    $stmt = $pdo->query("SHOW CREATE TABLE employes");
    $createTable = $stmt->fetch();
    
    echo "<pre style='background:#f5f5f5;padding:10px;border:1px solid #ccc;overflow:auto;'>";
    echo htmlspecialchars($createTable['Create Table']);
    echo "</pre>";
    
    // Afficher les contraintes et index
    echo "<h3>Index et contraintes :</h3>";
    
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
    
    // Tester l'insertion d'un enregistrement
    echo "<h3>Test d'insertion :</h3>";
    
    try {
        $testData = [
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test.user@example.com',
            'telephone' => '0123456789',
            'adresse' => '123 Test St',
            'code_postal' => '75000',
            'ville' => 'Paris',
            'pays' => 'France',
            'date_naissance' => '1990-01-01',
            'lieu_naissance' => 'Paris',
            'numero_secu' => '1900123456789',
            'poste' => 'Testeur',
            'date_embauche' => date('Y-m-d'),
            'salaire' => 30000.00,
            'statut' => 'CDD'
        ];
        
        $sql = "INSERT INTO employes (" . implode(', ', array_keys($testData)) . 
               ") VALUES (:" . implode(', :', array_keys($testData)) . ")";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute($testData);
        
        if ($result) {
            $lastId = $pdo->lastInsertId();
            echo "<div style='color:green;'>Insertion réussie ! ID : $lastId</div>";
            
            // Supprimer l'enregistrement de test
            $pdo->exec("DELETE FROM employes WHERE id = $lastId");
            echo "<div>Enregistrement de test supprimé.</div>";
        } else {
            echo "<div style='color:orange;'>L'insertion a échoué sans erreur.</div>";
        }
        
    } catch (PDOException $e) {
        echo "<div style='color:red;'>Erreur lors de l'insertion : " . $e->getMessage() . "</div>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
    
} catch (PDOException $e) {
    echo "<div style='color:red;'>Erreur de connexion : " . $e->getMessage() . "</div>";
}
?>
