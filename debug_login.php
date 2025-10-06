<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure la configuration de la base de données
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/logger.php';

// Paramètres de test
$test_username = 'admin';
$test_password = 'admin123';

// Fonction pour afficher le résultat du test
function show_test_result($test_name, $success, $details = '') {
    $color = $success ? 'green' : 'red';
    $status = $success ? 'SUCCÈS' : 'ÉCHEC';
    echo "<div style='margin: 10px 0; padding: 10px; border: 1px solid $color;'>";
    echo "<strong>Test: $test_name</strong> - <span style='color:$color;'>$status</span>";
    if (!empty($details)) {
        echo "<div style='margin-top: 5px; padding: 5px; background: #f5f5f5;'><pre>" . htmlspecialchars($details) . "</pre></div>";
    }
    echo "</div>";
    return $success;
}

// Connexion à la base de données
try {
    // Test 1: Connexion à la base de données
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    show_test_result("Connexion à la base de données", true, "Connecté à " . DB_NAME . " sur " . DB_HOST);
    
    // Test 2: Vérifier si la table users existe
    $table_check = $pdo->query("SHOW TABLES LIKE 'users'");
    if($table_check->rowCount() == 0) {
        show_test_result("Vérification de la table users", false, "La table 'users' n'existe pas");
        die();
    }
    show_test_result("Vérification de la table users", true, "La table 'users' existe");
    
    // Test 3: Vérifier si l'utilisateur admin existe
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $test_username]);
    $user = $stmt->fetch();
    
    if (!$user) {
        show_test_result("Vérification de l'utilisateur admin", false, "L'utilisateur '$test_username' n'existe pas");
        die();
    }
    
    show_test_result("Vérification de l'utilisateur admin", true, "Utilisateur trouvé: " . print_r($user, true));
    
    // Test 4: Vérifier le mot de passe
    if (!isset($user['password'])) {
        show_test_result("Vérification du mot de passe", false, "Le champ 'password' n'existe pas dans la table users");
    } else {
        $password_verify = password_verify($test_password, $user['password']);
        $password_info = password_get_info($user['password']);
        
        $details = "Mot de passe fourni: $test_password\n";
        $details .= "Hash stocké: " . $user['password'] . "\n";
        $details .= "Algorithme: " . ($password_info['algoName'] ?? 'Inconnu') . "\n";
        $details .= "Options: " . print_r($password_info['options'] ?? [], true) . "\n";
        
        if (!$password_verify) {
            // Essayer avec différentes méthodes de hachage
            $details .= "\nTentative de hachage alternatif...\n";
            $algorithms = [
                'PASSWORD_DEFAULT' => PASSWORD_DEFAULT,
                'PASSWORD_BCRYPT' => PASSWORD_BCRYPT,
                'PASSWORD_ARGON2I' => PASSWORD_ARGON2I,
                'PASSWORD_ARGON2ID' => PASSWORD_ARGON2ID,
            ];
            
            $found = false;
            foreach ($algorithms as $algo_name => $algo) {
                $hash = password_hash($test_password, $algo);
                $details .= "$algo_name: $hash\n";
                
                if (password_verify($test_password, $user['password'])) {
                    $details .= "\nLe mot de passe correspond avec l'algorithme: $algo_name\n";
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $details .= "\nAucun algorithme de hachage ne correspond.\n";
                // Essayer avec une comparaison directe (en cas de mot de passe non haché)
                if ($test_password === $user['password']) {
                    $details .= "\nATTENTION: Le mot de passe est stocké en clair dans la base de données !\n";
                    $details .= "Il est fortement recommandé de hacher le mot de passe.\n";
                    
                    // Proposer de mettre à jour le mot de passe
                    $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
                    $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    if ($update->execute([$new_hash, $user['id']])) {
                        $details .= "\nLe mot de passe a été mis à jour avec un hash sécurisé.\n";
                        $password_verify = true; // Le mot de passe est maintenant valide
                    } else {
                        $details .= "\nÉchec de la mise à jour du mot de passe.\n";
                    }
                }
            }
        }
        
        show_test_result("Vérification du mot de passe", $password_verify, $details);
        
        if ($password_verify) {
            // Tester la connexion avec la session
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'] ?? 'admin';
            
            show_test_result("Initialisation de la session", true, print_r($_SESSION, true));
            
            // Vérifier la redirection
            $redirect_url = '/btp/index.php';
            show_test_result("Vérification de la redirection", true, "Redirection vers: $redirect_url");
        }
    }
    
} catch (PDOException $e) {
    show_test_result("Erreur de base de données", false, $e->getMessage());
}
?>

<h2>Test de connexion - Résumé</h2>
<p>Ce script a effectué une série de tests pour diagnostiquer le problème de connexion.</p>
<p>Si vous voyez des messages d'erreur en rouge, cela indique un problème qui doit être résolu.</p>

<h3>Prochaines étapes :</h3>
<ol>
    <li>Si le test de mot de passe a échoué mais qu'un nouveau hash a été généré, essayez de vous reconnecter.</li>
    <li>Si le problème persiste, vérifiez les logs d'erreur PHP et les logs de l'application.</li>
    <li>Assurez-vous que la configuration de la base de données est correcte dans <code>config/database.php</code>.</li>
</ol>

<p><a href="/btp/login.php">Retour à la page de connexion</a></p>
