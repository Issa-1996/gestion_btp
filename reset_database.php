<?php
// Activer l'affichage des erreurs
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inclure la configuration de la base de données
require_once __DIR__ . '/config/database.php';

// Lire le contenu du fichier SQL
$sql = file_get_contents(__DIR__ . '/database/reset_database.sql');

if ($sql === false) {
    die("Impossible de lire le fichier SQL de réinitialisation.");
}

try {
    // Connexion à la base de données
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Exécuter les requêtes SQL
    $pdo->exec($sql);
    
    echo "<h2>Réinitialisation de la base de données réussie !</h2>";
    echo "<p>La base de données a été réinitialisée avec succès.</p>";
    
    // Afficher les informations de connexion
    echo "<h3>Identifiants de connexion :</h3>";
    echo "<ul>";
    echo "<li><strong>Nom d'utilisateur :</strong> admin</li>";
    echo "<li><strong>Mot de passe :</strong> admin123</li>";
    echo "<li><strong>Email :</strong> admin@example.com</li>";
    echo "</ul>";
    
    echo "<div style='background-color: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border: 1px solid #c3e6cb;'>";
    echo "<p><strong>Important :</strong> Changez ce mot de passe après votre première connexion pour des raisons de sécurité.</p>";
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
