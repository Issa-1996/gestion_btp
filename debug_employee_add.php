<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Débogage de l'ajout d'employé</h2>";

// Fonction pour afficher la structure de la table
function showTableStructure($pdo, $tableName) {
    echo "<h3>Structure de la table '$tableName' :</h3>";
    try {
        $stmt = $pdo->query("DESCRIBE `$tableName`");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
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
        
    } catch (Exception $e) {
        echo "<div style='color:red;'>Impossible de récupérer la structure de la table : " . $e->getMessage() . "</div>";
    }
}

try {
    // Connexion à la base de données
    $host = 'localhost';
    $dbname = 'btp_management';
    $username = 'root';
    $password = '';
    
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, $username, $password, $options);
    
    echo "<div style='color:green;'>Connexion à la base de données réussie.</div>";
    
    // Afficher la structure de la table employes
    showTableStructure($pdo, 'employes');
    
    // Tenter d'ajouter un employé
    echo "<h3>Test d'ajout d'un employé :</h3>";
    
    // Données de test
    $employeeData = [
        'nom' => 'Dupont',
        'prenom' => 'Jean',
        'email' => 'jean.dupont@example.com',
        'telephone' => '0123456789',
        'adresse' => '123 Rue de Test',
        'code_postal' => '75000',
        'ville' => 'Paris',
        'pays' => 'France',
        'date_naissance' => '1990-01-01',
        'lieu_naissance' => 'Paris',
        'numero_secu' => '1890123456789',
        'poste' => 'Développeur',
        'date_embauche' => date('Y-m-d'),
        'salaire' => 35000.00,
        'statut' => 'CDI'
    ];
    
    echo "<h4>Données à insérer :</h4>";
    echo "<pre>" . print_r($employeeData, true) . "</pre>";
    
    // Préparation de la requête
    $sql = "INSERT INTO employes (
                nom, prenom, email, telephone, adresse, code_postal, ville, pays,
                date_naissance, lieu_naissance, numero_secu, poste, date_embauche,
                salaire, statut
            ) VALUES (
                :nom, :prenom, :email, :telephone, :adresse, :code_postal, :ville, :pays,
                :date_naissance, :lieu_naissance, :numero_secu, :poste, :date_embauche,
                :salaire, :statut
            )";
    
    echo "<h4>Requête SQL :</h4>";
    echo "<pre>" . htmlspecialchars($sql) . "</pre>";
    
    // Exécution de la requête
    $pdo->beginTransaction();
    
    try {
        $stmt = $pdo->prepare($sql);
        
        // Lier les paramètres
        foreach ($employeeData as $key => $value) {
            $paramType = PDO::PARAM_STR;
            if (is_int($value)) {
                $paramType = PDO::PARAM_INT;
            } elseif (is_float($value)) {
                $paramType = PDO::PARAM_STR; // PDO ne supporte pas PARAM_FLOAT
            } elseif (is_null($value)) {
                $paramType = PDO::PARAM_NULL;
            } elseif (is_bool($value)) {
                $paramType = PDO::PARAM_BOOL;
            }
            
            $stmt->bindValue(":$key", $value, $paramType);
        }
        
        // Exécuter la requête
        $result = $stmt->execute();
        $lastInsertId = $pdo->lastInsertId();
        $pdo->commit();
        
        echo "<div style='color:green; font-weight:bold;'>Succès ! Employé ajouté avec l'ID : " . $lastInsertId . "</div>";
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
    
} catch (PDOException $e) {
    echo "<div style='color:red; font-weight:bold;'>ERREUR : " . $e->getMessage() . "</div>";
    
    // Afficher plus de détails sur l'erreur
    echo "<h4>Détails de l'erreur :</h4>";
    echo "<pre>Code d'erreur : " . $e->getCode() . "
Fichier : " . $e->getFile() . "
Ligne : " . $e->getLine() . "

Trace :
" . $e->getTraceAsString() . "

Infos PDO :";
    
    if (isset($pdo)) {
        echo "
Code d'état : " . $pdo->errorCode();
        echo "
Infos d'erreur : " . print_r($pdo->errorInfo(), true);
    }
    
    echo "</pre>";
}
?>
