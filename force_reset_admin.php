<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure la configuration de la base de données
require_once __DIR__ . '/config/database.php';

// Définir le nouveau mot de passe
$newPassword = 'admin123'; // Vous pouvez le changer selon vos besoins

try {
    // Connexion à la base de données
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    // Hacher le nouveau mot de passe
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    // Mettre à jour le mot de passe de l'admin
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    $stmt->execute([$hashedPassword]);
    
    // Vérifier si la mise à jour a réussi
    if ($stmt->rowCount() > 0) {
        echo "<h2 style='color:green'>Mot de passe administrateur réinitialisé avec succès !</h2>";
        echo "<p>Les nouveaux identifiants sont :</p>";
        echo "<ul>";
        echo "<li><strong>Nom d'utilisateur :</strong> admin</li>";
        echo "<li><strong>Nouveau mot de passe :</strong> " . htmlspecialchars($newPassword) . "</li>";
        echo "</ul>";
        echo '<p><a href="login.php" style="padding:8px 16px;background:#4CAF50;color:white;text-decoration:none;border-radius:4px;">Aller à la page de connexion</a></p>';
    } else {
        echo "<h2 style='color:orange'>Aucun utilisateur admin trouvé.</h2>";
        echo "<p>Vérifiez que l'utilisateur 'admin' existe dans la base de données.</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2 style='color:red'>Erreur :</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<h3>Détails de connexion :</h3>";
    echo "<pre>DSN: " . htmlspecialchars($dsn) . "\n";
    echo "Utilisateur: " . htmlspecialchars(DB_USER) . "</pre>";
}
?>