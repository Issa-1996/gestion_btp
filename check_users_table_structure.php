<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure la configuration de la base de données
require_once __DIR__ . '/config/database.php';

try {
    // Connexion à la base de données
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Fonction pour afficher une ligne de la structure
    function printColumn($name, $type, $null, $key, $default, $extra) {
        echo str_pad($name, 20) . " | " . 
             str_pad($type, 20) . " | " . 
             str_pad($null, 4) . " | " .
             str_pad($key, 3) . " | " .
             str_pad($default ?? 'NULL', 10) . " | " .
             $extra . "\n";
    }

    // Vérifier si la table users existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() === 0) {
        die("<div style='color: red;'>La table 'users' n'existe pas dans la base de données.</div>");
    }

    // Afficher la structure de la table users
    echo "<h2>Structure de la table users</h2>";
    echo "<pre>";
    printColumn('Champ', 'Type', 'Null', 'Key', 'Default', 'Extra');
    echo str_repeat("-", 80) . "\n";
    
    $stmt = $pdo->query("SHOW COLUMNS FROM users");
    $columns = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $columns[] = $row['Field'];
        printColumn(
            $row['Field'],
            $row['Type'],
            $row['Null'],
            $row['Key'],
            $row['Default'],
            $row['Extra']
        );
    }
    echo "</pre>";

    // Vérifier les champs requis
    $requiredFields = ['id', 'username', 'password', 'email', 'role'];
    $missingFields = array_diff($requiredFields, $columns);
    
    if (!empty($missingFields)) {
        echo "<div style='color: red;'>Champs manquants dans la table users: " . implode(', ', $missingFields) . "</div>";
    } else {
        echo "<div style='color: green;'>Tous les champs requis sont présents dans la table users.</div>";
    }
    
    // Vérifier les contraintes d'unicité
    $stmt = $pdo->query("SHOW INDEX FROM users WHERE Non_unique = 0");
    $uniqueIndexes = $stmt->fetchAll();
    
    echo "<h3>Contraintes d'unicité</h3>";
    if (empty($uniqueIndexes)) {
        echo "<div style='color: orange;'>Aucune contrainte d'unicité trouvée (recommandé d'en avoir pour username et email).</div>";
    } else {
        echo "<ul>";
        foreach ($uniqueIndexes as $index) {
            echo "<li>" . htmlspecialchars($index['Column_name']) . " (" . $index['Index_type'] . ")</li>";
        }
        echo "</ul>";
    }
    
    // Afficher les données de l'utilisateur admin
    echo "<h3>Utilisateur admin</h3>";
    $stmt = $pdo->query("SELECT * FROM users WHERE username = 'admin'");
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<pre>";
        print_r($admin);
        echo "</pre>";
        
        // Vérifier le mot de passe
        $testPassword = 'admin123';
        $passwordMatch = password_verify($testPassword, $admin['password']);
        
        echo "<h4>Test de vérification du mot de passe</h4>";
        echo "Mot de passe testé: 'admin123'<br>";
        echo "Résultat: " . ($passwordMatch ? 
             "<span style='color: green;'>Le mot de passe est valide</span>" : 
             "<span style='color: red;'>Le mot de passe est invalide</span>");
        
        // Afficher les infos sur le hash
        $hashInfo = password_get_info($admin['password']);
        echo "<h4>Informations sur le hash du mot de passe</h4>";
        echo "<pre>";
        print_r($hashInfo);
        echo "</pre>";
        
        if (!$passwordMatch) {
            echo "<h4>Réparation suggérée</h4>";
            echo "<p>Le mot de passe ne correspond pas. Voulez-vous le réinitialiser ?</p>";
            echo "<form method='post'>";
            echo "<input type='hidden' name='reset_password' value='1'>";
            echo "<button type='submit'>Réinitialiser le mot de passe admin</button>";
            echo "</form>";
            
            if (isset($_POST['reset_password'])) {
                $newHash = password_hash($testPassword, PASSWORD_DEFAULT);
                $update = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
                if ($update->execute([$newHash])) {
                    echo "<div style='color: green;'>Le mot de passe a été réinitialisé avec succès.</div>";
                    echo "Nouveau hash: " . $newHash;
                } else {
                    echo "<div style='color: red;'>Erreur lors de la réinitialisation du mot de passe.</div>";
                }
            }
        }
    } else {
        echo "<div style='color: red;'>Aucun utilisateur 'admin' trouvé dans la base de données.</div>";
    }
    
} catch (PDOException $e) {
    echo "<div style='color: red;'>Erreur de base de données : " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    pre { background: #f5f5f5; padding: 10px; border: 1px solid #ddd; overflow-x: auto; }
    button { padding: 5px 10px; cursor: pointer; }
</style>
