<?php
// Script de réinitialisation du mot de passe administrateur
require_once __DIR__ . '/config/database.php';

// Nouveau mot de passe (à modifier selon vos besoins)
$newPassword = 'admin123';
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

try {
    // Connexion à la base de données
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Mise à jour du mot de passe de l'administrateur
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    $stmt->execute([$hashedPassword]);
    
    if ($stmt->rowCount() > 0) {
        echo "Le mot de passe de l'administrateur a été réinitialisé avec succès.\n";
        echo "Nouveau mot de passe : " . $newPassword . "\n";
    } else {
        echo "Aucun utilisateur administrateur trouvé.\n";
    }
    
} catch (PDOException $e) {
    die("Erreur lors de la réinitialisation du mot de passe : " . $e->getMessage() . "\n");
}

echo "\nAttention : Ce script doit être supprimé après utilisation pour des raisons de sécurité.\n";
?>
