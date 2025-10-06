<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/config/init.php';

// Activer l'affichage des erreurs
if (defined('DEBUG_MODE') && DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);  
    ini_set('display_errors', 0);
}

// Inclure le gestionnaire de logs
require_once __DIR__ . '/config/logger.php';

// La fonction log_message est maintenant définie dans config/logger.php

// Vérifier si l'utilisateur est déjà connecté, si oui, le rediriger vers la page d'accueil
if(isset($_SESSION['user_id'])){
    header('Location: /btp/index.php');
    exit;
}

// Définir des variables et initialiser avec des valeurs vides
$username = $password = '';
$username_err = $password_err = $login_err = '';

// Traitement des données du formulaire lors de la soumission du formulaire
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // Vérifier si le nom d'utilisateur est vide
    if(empty(trim($_POST['username']))){
        $username_err = 'Veuillez saisir votre nom d\'utilisateur.';
    } else{
        $username = trim($_POST['username']);
    }
    
    // Vérifier si le mot de passe est vide
    if(empty(trim($_POST['password']))){
        $password_err = 'Veuillez saisir votre mot de passe.';
    } else{
        $password = trim($_POST['password']);
    }
    
    // Valider les identifiants
    if(empty($username_err) && empty($password_err)){
        try {
            log_message("Tentative de connexion pour l'utilisateur: $username");
            
            // Vérifier d'abord si la table users existe
            $table_check = $pdo->query("SHOW TABLES LIKE 'users'");
            if($table_check->rowCount() == 0) {
                throw new PDOException("La table 'users' n'existe pas dans la base de données");
            }
            
            // Vérifier si l'utilisateur existe
            $sql = "SELECT id, username, password, role, first_name, last_name FROM users WHERE username = :username LIMIT 1";
            log_message("Requête SQL: $sql");
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            
            // Exécuter la requête
            log_message("Exécution de la requête...");
            if($stmt->execute()){
                
                // Vérifier si l'utilisateur existe
                if($stmt->rowCount() == 1){                    
                    // Récupérer les données de l'utilisateur
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    // Journalisation des informations de débogage
                    log_message("Utilisateur trouvé: " . print_r($user, true));
                    
                    // Vérifier si le mot de passe est vide dans la base de données
                    if(empty($user['password'])) {
                        log_message("ATTENTION: Le mot de passe est vide dans la base de données pour l'utilisateur: $username");
                        $login_err = 'Erreur de configuration du compte. Veuillez contacter l\'administrateur.';
                    } else {
                        // Vérifier le mot de passe avec des logs détaillés
                        log_message("=== DÉBUT VÉRIFICATION MOT DE PASSE ===");
                        log_message("Type de mot de passe fourni: " . gettype($password));
                        log_message("Valeur du mot de passe fourni: '" . $password . "'");
                        log_message("Longueur du mot de passe fourni: " . strlen($password));
                        
                        log_message("Type de hash stocké: " . gettype($user['password']));
                        log_message("Valeur du hash stocké: '" . $user['password'] . "'");
                        
                        $hashInfo = password_get_info($user['password']);
                        log_message("Informations sur le hachage: " . print_r($hashInfo, true));
                        
                        // Vérification du mot de passe
                        $passwordMatch = password_verify($password, $user['password']);
                        log_message("Résultat de password_verify(): " . ($passwordMatch ? 'VRAI' : 'FAUX'));
                        
                        // Vérification alternative si nécessaire
                        if (!$passwordMatch) {
                            log_message("Échec de la vérification standard, tentative alternative...");
                            // Essayer avec une conversion de type explicite
                            $passwordMatch = password_verify((string)$password, (string)$user['password']);
                            log_message("Résultat après conversion de type: " . ($passwordMatch ? 'VRAI' : 'FAUX'));
                            
                            // Vérifier si le mot de passe est stocké en clair (à des fins de débogage uniquement)
                            if ($password === $user['password']) {
                                log_message("ATTENTION: Le mot de passe semble stocké en clair dans la base de données !");
                                $passwordMatch = true; // Forcer la correspondance pour le débogage
                            }
                        }
                        
                        log_message("=== FIN VÉRIFICATION MOT DE PASSE ===");
                    
                        if($passwordMatch){
                            // Le mot de passe est correct, stocker les données dans la session
                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['username'] = $user['username'];
                            $_SESSION['role'] = $user['role'] ?? 'user';
                            $_SESSION['first_name'] = $user['first_name'] ?? '';
                            $_SESSION['last_name'] = $user['last_name'] ?? '';
                            
                            // Mettre à jour la date de dernière connexion
                            $updateStmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
                            $updateStmt->execute([':id' => $user['id']]);
                            
                            log_message("Connexion réussie pour l'utilisateur: $username");
                            
                            // Rediriger vers la page d'accueil
                            header('Location: /btp/index.php');
                            exit;
                        } else {
                            log_message("Échec de la vérification du mot de passe pour l'utilisateur: $username");
                            $login_err = 'Nom d\'utilisateur ou mot de passe invalide.';
                        }
                    }
                } else {
                    // Utilisateur non trouvé
                    log_message("Aucun utilisateur trouvé avec le nom: $username");
                    $login_err = 'Nom d\'utilisateur ou mot de passe invalide.';
                }
            } else {
                $login_err = 'Une erreur est survenue. Veuillez réessayer plus tard.';
            }
        } catch (PDOException $e) {
            error_log('Erreur de connexion : ' . $e->getMessage());
            $login_err = 'Une erreur est survenue lors de la connexion.';
        }
    }
    
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font: 14px sans-serif; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .login-container { 
            width: 100%;
            max-width: 400px;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-logo img {
            max-width: 180px;
            height: auto;
            margin-bottom: 15px;
        }
        .login-title {
            color: #333;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .login-subtitle {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        .form-floating {
            margin-bottom: 1.25rem;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .btn-login {
            height: 50px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #6c757d;
        }
        .login-footer a {
            color: #0d6efd;
            text-decoration: none;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 5;
        }
        .password-toggle:hover {
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-logo">
            <img src="/btp/assets/images/logo.png" alt="Logo" class="img-fluid">
            <h2 class="login-title">Gestion BTP</h2>
            <p class="login-subtitle">Veuillez vous connecter pour continuer</p>
        </div>
        
        <?php if(!empty($login_err)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $login_err; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>
            <?php echo csrfField(); ?>
            <div class="form-floating mb-3">
                <input type="text" name="username" id="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" 
                       value="<?php echo htmlspecialchars($username); ?>" placeholder="Nom d'utilisateur">
                <label for="username">Nom d'utilisateur</label>
                <?php if (!empty($username_err)): ?>
                    <div class="invalid-feedback"><?php echo $username_err; ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-floating mb-3 position-relative">
                <input type="password" name="password" id="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" 
                       placeholder="Mot de passe">
                <label for="password">Mot de passe</label>
                <span class="password-toggle" id="togglePassword">
                    <i class="fas fa-eye"></i>
                </span>
                <?php if (!empty($password_err)): ?>
                    <div class="invalid-feedback"><?php echo $password_err; ?></div>
                <?php endif; ?>
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                </button>
            </div>
            
            <div class="login-footer">
                <a href="/btp/auth/forgot-password.php">Mot de passe oublié ?</a>
            </div>
        </form>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Afficher/masquer le mot de passe
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Focus sur le champ username au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('username').focus();
        });
    </script>
</body>
</html>
