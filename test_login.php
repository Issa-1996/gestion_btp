<?php
// Activer l'affichage des erreurs
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inclure la configuration de la base de données
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/init.php';

// Fonction pour tester la connexion
function testLogin($username, $password) {
    global $pdo;
    
    try {
        $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        
        if ($user = $stmt->fetch()) {
            if (password_verify($password, $user['password'])) {
                return [
                    'success' => true,
                    'message' => 'Connexion réussie !',
                    'user' => $user
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Mot de passe incorrect',
                    'user_found' => true
                ];
            }
        } else {
            return [
                'success' => false,
                'message' => 'Utilisateur non trouvé',
                'user_found' => false
            ];
        }
    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Erreur de base de données : ' . $e->getMessage()
        ];
    }
}

// Tester la connexion avec les identifiants admin
$result = testLogin('admin', 'admin123');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Test de Connexion</h3>
                    </div>
                    <div class="card-body">
                        <h4>Résultat du test :</h4>
                        <?php if ($result['success']): ?>
                            <div class="alert alert-success">
                                <strong>Succès !</strong> <?php echo $result['message']; ?>
                                <pre class="mt-3"><?php print_r($result['user']); ?></pre>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger">
                                <strong>Échec :</strong> <?php echo $result['message']; ?>
                                <?php if (isset($result['user_found']) && $result['user_found']): ?>
                                    <p class="mt-2">L'utilisateur existe mais le mot de passe est incorrect.</p>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (isset($result['user_found']) && !$result['user_found']): ?>
                                <div class="mt-4">
                                    <h5>Utilisateurs existants dans la base de données :</h5>
                                    <?php
                                    try {
                                        $users = $pdo->query("SELECT id, username, email, role FROM users")->fetchAll();
                                        if (empty($users)) {
                                            echo "<p class='text-warning'>Aucun utilisateur trouvé dans la base de données.</p>";
                                        } else {
                                            echo "<ul class='list-group'>";
                                            foreach ($users as $user) {
                                                echo "<li class='list-group-item'>" . 
                                                     htmlspecialchars("{$user['username']} ({$user['email']}) - {$user['role']}") . 
                                                     "</li>";
                                            }
                                            echo "</ul>";
                                        }
                                    } catch (PDOException $e) {
                                        echo "<p class='text-danger'>Erreur lors de la récupération des utilisateurs : " . 
                                             htmlspecialchars($e->getMessage()) . "</p>";
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                            <h5>Détails de la connexion :</h5>
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <strong>Base de données :</strong> <?php echo DB_NAME; ?>
                                </li>
                                <li class="list-group-item">
                                    <strong>Hôte :</strong> <?php echo DB_HOST; ?>
                                </li>
                                <li class="list-group-item">
                                    <strong>Utilisateur :</strong> <?php echo DB_USER; ?>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <a href="/btp/login.php" class="btn btn-primary">
                                Aller à la page de connexion
                            </a>
                            <a href="/btp/reset_database.php" class="btn btn-warning">
                                Réinitialiser la base de données
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
