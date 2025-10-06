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
    
    // Vérifier si la table users existe
    $table_check = $pdo->query("SHOW TABLES LIKE 'users'");
    if($table_check->rowCount() == 0) {
        die("Erreur : La table 'users' n'existe pas dans la base de données.");
    }
    
    // Afficher la structure de la table users
    echo "<h2>Structure de la table 'users'</h2>";
    $structure = $pdo->query("DESCRIBE users")->fetchAll();
    echo "<pre>";
    print_r($structure);
    echo "</pre>";
    
    // Afficher les utilisateurs existants
    echo "<h2>Utilisateurs existants</h2>";
    $users = $pdo->query("SELECT id, username, email, role, created_at FROM users")->fetchAll();
    
    if (count($users) > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Nom d'utilisateur</th><th>Email</th><th>Rôle</th><th>Créé le</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['id']) . "</td>";
            echo "<td>" . htmlspecialchars($user['username']) . "</td>";
            echo "<td>" . htmlspecialchars($user['email'] ?? 'Non défini') . "</td>";
            echo "<td>" . htmlspecialchars($user['role'] ?? 'user') . "</td>";
            echo "<td>" . htmlspecialchars($user['created_at']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Aucun utilisateur trouvé dans la table.";
    }
    
    // Vérifier le mot de passe de l'admin
    echo "<h2>Vérification du mot de passe admin</h2>";
    $admin = $pdo->query("SELECT * FROM users WHERE username = 'admin' LIMIT 1")->fetch();
    
    if ($admin) {
        echo "<p>Compte admin trouvé :</p>";
        echo "<pre>" . print_r($admin, true) . "</pre>";
        
        // Vérifier le mot de passe
        if (isset($admin['password'])) {
            $password = 'admin123';
            $isValid = password_verify($password, $admin['password']);
            
            echo "<p>Vérification du mot de passe 'admin123' : " . 
                 ($isValid ? '<span style="color:green;">RÉUSSI</span>' : '<span style="color:red;">ÉCHEC</span>') . 
                 "</p>";
            
            if (!$isValid) {
                echo "<p>Détails du hash :</p>";
                echo "<pre>" . print_r(password_get_info($admin['password']), true) . "</pre>";
                
                // Essayer de recréer le hash
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                echo "<p>Nouveau hash généré : $newHash</p>";
                
                // Mettre à jour le mot de passe
                $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($update->execute([$newHash, $admin['id']])) {
                    echo "<p style='color:green;'>Mot de passe admin mis à jour avec succès.</p>";
                    
                    // Vérifier le nouveau mot de passe
                    $updatedAdmin = $pdo->query("SELECT * FROM users WHERE id = " . $admin['id'])->fetch();
                    $isValidNow = password_verify($password, $updatedAdmin['password']);
                    echo "<p>Vérification après mise à jour : " . 
                         ($isValidNow ? '<span style="color:green;">RÉUSSI</span>' : '<span style="color:red;">ÉCHEC</span>') . 
                         "</p>";
                } else {
                    echo "<p style='color:red;'>Erreur lors de la mise à jour du mot de passe.</p>";
                }
            }
        } else {
            echo "<p style='color:red;'>Aucun mot de passe trouvé pour cet utilisateur.</p>";
        }
    } else {
        echo "<p>Aucun compte admin trouvé.</p>";
    }
    
} catch (PDOException $e) {
    die("<div style='color:red;'>Erreur de base de données : " . $e->getMessage() . "</div>");
}
?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    pre { background: #f4f4f4; padding: 10px; border: 1px solid #ddd; overflow-x: auto; }
    table { border-collapse: collapse; margin: 20px 0; }
    th, td { padding: 8px 12px; text-align: left; border: 1px solid #ddd; }
    th { background-color: #f2f2f2; }
</style>
