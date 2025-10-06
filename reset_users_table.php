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
    
    // Désactiver temporairement les contraintes de clé étrangère
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    
    // Supprimer la table users si elle existe
    $pdo->exec('DROP TABLE IF EXISTS users');
    
    // Créer la table users avec la structure correcte
    $sql = "
    CREATE TABLE `users` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
      `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
      `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
      `role` enum('admin','manager','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
      `first_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
      `last_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
      `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
      `status` tinyint(1) NOT NULL DEFAULT '1',
      `last_login` datetime DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
      `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
      PRIMARY KEY (`id`),
      UNIQUE KEY `username` (`username`),
      UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    $pdo->exec($sql);
    
    // Insérer un utilisateur administrateur par défaut
    $username = 'admin';
    $email = 'admin@example.com';
    $password = 'admin123';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password, email, role, first_name, last_name, status) 
        VALUES (?, ?, ?, 'admin', 'Admin', 'System', 1)
    ");
    
    $stmt->execute([$username, $hashedPassword, $email]);
    
    // Réactiver les contraintes de clé étrangère
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    
    echo "<h2>Réinitialisation réussie !</h2>";
    echo "<p>La table 'users' a été réinitialisée avec succès.</p>";
    echo "<h3>Identifiants de connexion :</h3>";
    echo "<ul>";
    echo "<li><strong>Nom d'utilisateur :</strong> " . htmlspecialchars($username) . "</li>";
    echo "<li><strong>Mot de passe :</strong> " . htmlspecialchars($password) . "</li>";
    echo "<li><strong>Email :</strong> " . htmlspecialchars($email) . "</li>";
    echo "</ul>";
    
    echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0; border: 1px solid #f5c6cb;'>";
    echo "<strong>Important :</strong> Changez ce mot de passe après votre première connexion pour des raisons de sécurité.";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div style='color: red; padding: 10px; margin: 10px 0; border: 1px solid red;'>";
    echo "<h3>Erreur lors de la réinitialisation :</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Code d'erreur : " . $e->getCode() . "</p>";
    echo "</div>";
}

// Lien pour retourner à la page de connexion
echo "<p><a href='/btp/login.php' style='display: inline-block; padding: 8px 16px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;'>Aller à la page de connexion</a></p>";

// Supprimer ce fichier après utilisation
if (isset($_SERVER['HTTP_HOST'])) {
    echo "<script>
        if (confirm('Voulez-vous supprimer ce fichier de réinitialisation pour des raisons de sécurité ?')) {
            fetch('delete_self.php')
                .then(response => response.text())
                .then(data => console.log(data))
                .catch(error => console.error('Erreur:', error));
        }
    </script>";
}
?>
