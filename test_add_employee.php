<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure la configuration de la base de données
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/init.php';

echo "<h2>Test d'ajout d'un employé</h2>";

try {
    // Connexion à la base de données
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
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
    
    echo "<h3>Données de test :</h3>";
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
    
    echo "<h3>Requête SQL :</h3>";
    echo "<pre>" . htmlspecialchars($sql) . "</pre>";
    
    $pdo->beginTransaction();
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute($employeeData);
    $pdo->commit();
    
    if ($result) {
        $employeeId = $pdo->lastInsertId();
        echo "<div style='color:green; font-weight:bold;'>Succès ! Employé ajouté avec l'ID : " . $employeeId . "</div>";
    } else {
        echo "<div style='color:red; font-weight:bold;'>Échec de l'ajout de l'employé.</div>";
    }
    
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    echo "<div style='color:red; font-weight:bold;'>ERREUR : " . $e->getMessage() . "</div>";
    echo "<h3>Détails de l'erreur :</h3>";
    echo "<pre>Code d'erreur : " . $e->getCode() . "
Fichier : " . $e->getFile() . "
Ligne : " . $e->getLine() . "

Trace :
" . $e->getTraceAsString() . "</pre>";
    
    // Afficher les informations de connexion (uniquement en mode débogage)
    echo "<h3>Informations de connexion :</h3>";
    echo "<pre>DSN : " . htmlspecialchars($dsn) . "
Utilisateur : " . htmlspecialchars(DB_USER) . "</pre>";
}

// Afficher la structure de la table employes
echo "<h3>Structure de la table 'employes' :</h3>";
try {
    $stmt = $pdo->query("DESCRIBE employes");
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
?>
