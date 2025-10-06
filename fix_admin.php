<?php
/**
 * Script de correction du compte administrateur
 * 
 * Ce script permet de vérifier et de corriger le compte administrateur.
 * Il crée le compte s'il n'existe pas ou met à jour le mot de passe si nécessaire.
 */

// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure la configuration de la base de données
require_once __DIR__ . '/config/database.php';

// Paramètres du compte administrateur
$admin_username = 'admin';
$admin_password = 'admin123';
$admin_email = 'admin@example.com';
$admin_first_name = 'Administrateur';
$admin_last_name = 'Système';

// Hacher le mot de passe
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Connexion à la base de données
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Vérifier si la table users existe
    $table_check = $pdo->query("SHOW TABLES LIKE 'users'");
    if($table_check->rowCount() == 0) {
        die("Erreur : La table 'users' n'existe pas dans la base de données.");
    }
    
    // Vérifier si l'utilisateur admin existe
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute([':username' => $admin_username]);
    $admin = $stmt->fetch();
    
    if ($admin) {
        // Mettre à jour l'administrateur existant
        $stmt = $pdo->prepare("
            UPDATE users 
            SET password = :password,
                email = :email,
                first_name = :first_name,
                last_name = :last_name,
                role = 'admin',
                updated_at = NOW()
            WHERE username = :username
        ");
        
        $result = $stmt->execute([
            ':username' => $admin_username,
            ':password' => $hashed_password,
            ':email' => $admin_email,
            ':first_name' => $admin_first_name,
            ':last_name' => $admin_last_name
        ]);
        
        if ($result) {
            echo "<div style='color: green;'>Le compte administrateur a été mis à jour avec succès.</div>";
            echo "<p>Nom d'utilisateur: $admin_username</p>";
            echo "<p>Mot de passe: $admin_password</p>";
            echo "<p>Email: $admin_email</p>";
            echo "<p>Rôle: admin</p>";
            
            // Afficher les informations de débogage
            echo "<h3>Informations de débogage :</h3>";
            echo "<pre>Hash du mot de passe: $hashed_password</pre>";
            
            // Vérifier le mot de passe
            $password_verify = password_verify($admin_password, $hashed_password);
            echo "<p>Vérification du mot de passe: " . ($password_verify ? 'Réussie' : 'Échouée') . "</p>";
            
            if (!$password_verify) {
                echo "<div style='color: red;'>Attention : Le mot de passe ne correspond pas au hash !</div>";
            }
        } else {
            echo "<div style='color: red;'>Erreur lors de la mise à jour du compte administrateur.</div>";
        }
    } else {
        // Créer un nouvel administrateur
        $stmt = $pdo->prepare("
            INSERT INTO users (username, password, email, first_name, last_name, role, created_at, updated_at)
            VALUES (:username, :password, :email, :first_name, :last_name, 'admin', NOW(), NOW())
        ");
        
        $result = $stmt->execute([
            ':username' => $admin_username,
            ':password' => $hashed_password,
            ':email' => $admin_email,
            ':first_name' => $admin_first_name,
            ':last_name' => $admin_last_name
        ]);
        
        if ($result) {
            echo "<div style='color: green;'>Le compte administrateur a été créé avec succès.</div>";
            echo "<p>Nom d'utilisateur: $admin_username</p>";
            echo "<p>Mot de passe: $admin_password</p>";
            echo "<p>Email: $admin_email</p>";
            echo "<p>Rôle: admin</p>";
            
            // Afficher les informations de débogage
            echo "<h3>Informations de débogage :</h3>";
            echo "<pre>Hash du mot de passe: $hashed_password</pre>";
            
            // Vérifier le mot de passe
            $password_verify = password_verify($admin_password, $hashed_password);
            echo "<p>Vérification du mot de passe: " . ($password_verify ? 'Réussie' : 'Échouée') . "</p>";
        } else {
            echo "<div style='color: red;'>Erreur lors de la création du compte administrateur.</div>";
        }
    }
    
} catch (PDOException $e) {
    die("<div style='color: red;'>Erreur de base de données : " . $e->getMessage() . "</div>");
}

// Afficher le formulaire de test de connexion
?>

<h2>Test de connexion</h2>
<form action="/btp/login.php" method="post">
    <input type="hidden" name="csrf_token" value="<?php echo bin2hex(random_bytes(32)); ?>">
    <div>
        <label>Nom d'utilisateur:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($admin_username); ?>" required>
    </div>
    <div>
        <label>Mot de passe:</label>
        <input type="password" name="password" value="<?php echo htmlspecialchars($admin_password); ?>" required>
    </div>
    <button type="submit">Tester la connexion</button>
</form>

<p><a href="/btp/login.php">Retour à la page de connexion</a></p>
