<?php
// Afficher les erreurs PHP
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Vérifier le fichier de log des erreurs
$error_log = ini_get('error_log');
echo "Fichier de log des erreurs : " . ($error_log ?: 'Non défini') . "<br>\n";

// Vérifier si on peut afficher les erreurs
echo "Affichage des erreurs : " . (ini_get('display_errors') ? 'Activé' : 'Désactivé') . "<br>\n";

// Tester la connexion à la base de données
try {
    require_once __DIR__ . '/config/database.php';
    
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    echo "Connexion à la base de données réussie.<br>\n";
    
    // Vérifier si la table users existe
    $tables = $pdo->query("SHOW TABLES LIKE 'users'")->fetchAll();
    if (empty($tables)) {
        echo "La table 'users' n'existe pas dans la base de données.<br>\n";
    } else {
        echo "La table 'users' existe.<br>\n";
        
        // Vérifier le contenu de la table users
        $users = $pdo->query("SELECT * FROM users")->fetchAll();
        echo "Nombre d'utilisateurs : " . count($users) . "<br>\n";
        
        if (!empty($users)) {
            echo "<h3>Utilisateurs trouvés :</h3>";
            echo "<pre>";
            print_r($users);
            echo "</pre>";
        }
    }
    
} catch (PDOException $e) {
    echo "<div style='color:red;'>Erreur de connexion à la base de données : " . $e->getMessage() . "</div><br>\n";
}

// Vérifier les erreurs PHP récentes
$error_log_path = ini_get('error_log');
if ($error_log_path && file_exists($error_log_path)) {
    $errors = file_get_contents($error_log_path);
    if (strlen($errors) > 0) {
        echo "<h3>Dernières erreurs du journal :</h3>";
        echo "<pre>" . htmlspecialchars($errors) . "</pre>";
    } else {
        echo "Aucune erreur récente dans le journal.<br>\n";
    }
}

// Lien pour retourner à la page de connexion
echo "<p><a href='/btp/login.php'>Retour à la page de connexion</a></p>";
?>
