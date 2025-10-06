<?php
// Script pour vérifier les utilisateurs existants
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
    $tableExists = $pdo->query("SHOW TABLES LIKE 'users'")->rowCount() > 0;
    
    if (!$tableExists) {
        die("La table 'users' n'existe pas dans la base de données.\n");
    }
    
    // Récupérer tous les utilisateurs
    $users = $pdo->query("SELECT id, username, email, role FROM users")->fetchAll();
    
    if (empty($users)) {
        echo "Aucun utilisateur trouvé dans la base de données.\n";
        
        // Proposer de créer un utilisateur admin
        echo "\nVoulez-vous créer un utilisateur administrateur ? (y/n) ";
        $handle = fopen("php://stdin", "r");
        $response = trim(fgets($handle));
        
        if (strtolower($response) === 'y') {
            $username = 'admin';
            $email = 'admin@example.com';
            $password = 'admin123';
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role, first_name, last_name, status) VALUES (?, ?, ?, 'admin', 'Admin', 'System', 1)");
            $stmt->execute([$username, $hashedPassword, $email]);
            
            echo "\nUtilisateur administrateur créé avec succès !\n";
            echo "Nom d'utilisateur: " . $username . "\n";
            echo "Mot de passe: " . $password . "\n";
            echo "Email: " . $email . "\n\n";
            echo "IMPORTANT : Changez ce mot de passe après votre première connexion.\n";
        }
    } else {
        echo "Utilisateurs trouvés dans la base de données :\n";
        echo str_pad("ID", 5) . str_pad("Nom d'utilisateur", 20) . str_pad("Email", 30) . "Rôle\n";
        echo str_repeat("-", 70) . "\n";
        
        foreach ($users as $user) {
            echo str_pad($user['id'], 5) . 
                 str_pad($user['username'], 20) . 
                 str_pad(substr($user['email'], 0, 28), 30) . 
                 $user['role'] . "\n";
        }
    }
    
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage() . "\n");
}
?>
