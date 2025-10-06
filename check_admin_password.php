<?php
// Activer l'affichage des erreurs
ini_set('display_errors', 1);
error_reporting(E_ALL);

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
    
    // Récupérer l'utilisateur admin
    $stmt = $pdo->query("SELECT * FROM users WHERE username = 'admin'");
    $admin = $stmt->fetch();
    
    if (!$admin) {
        die("Aucun utilisateur 'admin' trouvé dans la base de données.");
    }
    
    echo "<h2>Informations de l'utilisateur admin</h2>";
    echo "<pre>";
    print_r($admin);
    echo "</pre>";
    
    // Tester la vérification du mot de passe
    $testPassword = 'admin123';
    $passwordMatch = password_verify($testPassword, $admin['password']);
    
    echo "<h2>Test de vérification du mot de passe</h2>";
    echo "<p>Test du mot de passe : 'admin123'</p>";
    echo "<p>Le mot de passe correspond : " . ($passwordMatch ? 'OUI' : 'NON') . "</p>";
    
    // Vérifier l'algorithme de hachage
    $hashInfo = password_get_info($admin['password']);
    echo "<h2>Informations sur le hachage</h2>";
    echo "<pre>";
    print_r($hashInfo);
    echo "</pre>";
    
    // Si le mot de passe ne correspond pas, essayer de le réhasher
    if (!$passwordMatch) {
        echo "<h2>Réessayer avec un nouveau hachage</h2>";
        $newHash = password_hash($testPassword, PASSWORD_DEFAULT);
        $passwordMatch = password_verify($testPassword, $newHash);
        
        echo "<p>Nouveau hachage généré : " . htmlspecialchars($newHash) . "</p>";
        echo "<p>Le nouveau hachage correspond : " . ($passwordMatch ? 'OUI' : 'NON') . "</p>";
        
        // Mettre à jour le mot de passe dans la base de données
        $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
        $updateStmt->execute([$newHash]);
        
        echo "<div style='background-color: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border: 1px solid #c3e6cb;'>";
        echo "Le mot de passe de l'administrateur a été mis à jour avec succès.<br>";
        echo "Essayez de vous connecter à nouveau avec le mot de passe 'admin123'.";
        echo "</div>";
    }
    
} catch (PDOException $e) {
    echo "<div style='color: red; padding: 10px; margin: 10px 0; border: 1px solid red;'>";
    echo "<h3>Erreur :</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

// Lien pour retourner à la page de connexion
echo "<p><a href='/btp/login.php' style='display: inline-block; padding: 8px 16px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;'>Retour à la page de connexion</a></p>";
?>
