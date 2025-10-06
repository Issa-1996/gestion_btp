<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure la configuration de la base de données
require_once __DIR__ . '/config/init.php';

// Fonction pour afficher les informations de la table
function checkUsersTable($pdo) {
    try {
        // Vérifier si la table existe
        $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() === 0) {
            return "La table 'users' n'existe pas dans la base de données.\n";
        }
        
        $output = "=== Structure de la table 'users' ===\n";
        
        // Afficher la structure de la table
        $stmt = $pdo->query("DESCRIBE users");
        $output .= "\nStructure :\n";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $output .= "- " . $row['Field'] . " : " . $row['Type'] . 
                     (strtoupper($row['Null']) === 'NO' ? " NOT NULL" : "") . 
                     (!empty($row['Default']) ? " DEFAULT '" . $row['Default'] . "'" : "") . 
                     (!empty($row['Extra']) ? " " . $row['Extra'] : "") . "\n";
        }
        
        // Compter le nombre d'utilisateurs
        $count = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch(PDO::FETCH_ASSOC)['count'];
        $output .= "\nNombre d'utilisateurs : " . $count . "\n";
        
        // Afficher les 5 premiers utilisateurs (sans les mots de passe)
        if ($count > 0) {
            $output .= "\nListe des utilisateurs (limité à 5) :\n";
            $users = $pdo->query("SELECT id, username, email, role, first_name, last_name, created_at, last_login FROM users LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($users as $user) {
                $output .= "- " . $user['username'] . " (" . $user['email'] . ") - " . $user['role'] . "\n";
                $output .= "  Nom complet : " . $user['first_name'] . " " . $user['last_name'] . "\n";
                $output .= "  Créé le : " . $user['created_at'] . " | Dernière connexion : " . ($user['last_login'] ?? 'Jamais') . "\n";
            }
        }
        
        // Vérifier si l'utilisateur admin existe
        $admin = $pdo->query("SELECT username, password FROM users WHERE username = 'admin' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        if ($admin) {
            $output .= "\n=== Compte administrateur ===\n";
            $output .= "Nom d'utilisateur : " . $admin['username'] . "\n";
            $output .= "Mot de passe hashé : " . $admin['password'] . "\n";
            $output .= "Longueur du hash : " . strlen($admin['password']) . " caractères\n";
            $output .= "Algorithme de hachage : " . (password_get_info($admin['password'])['algoName'] ?? 'Inconnu') . "\n";
        } else {
            $output .= "\nAucun compte administrateur trouvé.\n";
        }
        
        return $output;
        
    } catch (PDOException $e) {
        return "Erreur lors de la vérification de la table 'users': " . $e->getMessage() . "\n";
    }
}

// Exécuter la vérification
$result = checkUsersTable($pdo);

// Afficher le résultat au format lisible
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vérification de la table users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        pre { 
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            white-space: pre-wrap;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Vérification de la table users</h1>
        <div class="card mt-4">
            <div class="card-header">
                <h2>Résultats</h2>
            </div>
            <div class="card-body">
                <pre><?php echo htmlspecialchars($result); ?></pre>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h2>Actions</h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <a href="/btp/reset_database.php" class="btn btn-warning">
                        Réinitialiser la base de données
                    </a>
                    <a href="/btp/login.php" class="btn btn-primary">
                        Retour à la page de connexion
                    </a>
                </div>
                
                <div class="alert alert-info">
                    <h5>Si vous ne parvenez pas à vous connecter :</h5>
                    <ol>
                        <li>Vérifiez que la table 'users' existe et contient des utilisateurs</li>
                        <li>Assurez-vous que le mot de passe est correctement haché</li>
                        <li>Si nécessaire, réinitialisez la base de données avec le bouton ci-dessus</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
