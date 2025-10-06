<?php
// Script pour créer un administrateur via SQL direct
require_once __DIR__ . '/config/database.php';

// Paramètres du nouvel administrateur
$username = 'admin';
$password = 'admin123';  // Mot de passe à changer après la première connexion
$email = 'admin@example.com';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Requête SQL pour créer la table si elle n'existe pas et insérer l'administrateur
$sql = <<<SQL
-- Création de la table users si elle n'existe pas
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','manager','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `first_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Suppression de l'utilisateur admin existant s'il existe
DELETE FROM `users` WHERE `username` = 'admin';

-- Insertion du nouvel administrateur
INSERT INTO `users` (
  `username`, 
  `password`, 
  `email`, 
  `role`, 
  `first_name`, 
  `last_name`, 
  `status`
) VALUES (
  '{$username}',
  '{$hashedPassword}',
  '{$email}',
  'admin',
  'Admin',
  'System',
  1
);
SQL;

try {
    // Connexion à la base de données
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Exécution des requêtes SQL
    $pdo->exec($sql);
    
    // Vérification de l'insertion
    $stmt = $pdo->query("SELECT * FROM users WHERE username = 'admin'");
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<h2>Administrateur créé avec succès !</h2>";
        echo "<p>Vous pouvez maintenant vous connecter avec les identifiants suivants :</p>";
        echo "<ul>";
        echo "<li><strong>Nom d'utilisateur :</strong> " . htmlspecialchars($username) . "</li>";
        echo "<li><strong>Mot de passe :</strong> " . htmlspecialchars($password) . "</li>";
        echo "<li><strong>Email :</strong> " . htmlspecialchars($email) . "</li>";
        echo "</ul>";
        echo "<p style='color: red; font-weight: bold;'>IMPORTANT : Changez ce mot de passe après votre première connexion !</p>";
    } else {
        echo "<p style='color: red;'>Erreur lors de la création de l'administrateur.</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2>Erreur :</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<h3>Détails techniques :</h3>";
    echo "<pre>" . htmlspecialchars($sql) . "</pre>";
}

// Lien pour se connecter
echo "<p><a href='/btp/login.php'>Aller à la page de connexion</a></p>";

// Suppression automatique de ce fichier après utilisation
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
