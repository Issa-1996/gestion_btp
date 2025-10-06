<?php
// Désactiver l'affichage des erreurs en production
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Fonction pour afficher les messages
function showMessage($message, $type = 'info') {
    $class = '';
    switch($type) {
        case 'success':
            $class = 'alert-success';
            break;
        case 'error':
            $class = 'alert-danger';
            break;
        case 'warning':
            $class = 'alert-warning';
            break;
        default:
            $class = 'alert-info';
    }
    echo "<div class='alert {$class}'>{$message}</div>";
}

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $db_host = $_POST['db_host'] ?? 'localhost';
    $db_name = $_POST['db_name'] ?? 'btp_management';
    $db_user = $_POST['db_user'] ?? 'root';
    $db_pass = $_POST['db_pass'] ?? '';
    $admin_username = $_POST['admin_username'] ?? 'admin';
    $admin_password = password_hash($_POST['admin_password'] ?? 'admin123', PASSWORD_DEFAULT);
    $admin_email = $_POST['admin_email'] ?? 'admin@example.com';
    
    try {
        // Essayer de se connecter à la base de données
        $conn = new mysqli($db_host, $db_user, $db_pass);
        
        // Vérifier la connexion
        if ($conn->connect_error) {
            throw new Exception("Échec de la connexion à la base de données: " . $conn->connect_error);
        }
        
        // Créer la base de données si elle n'existe pas
        $sql = "CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        if (!$conn->query($sql)) {
            throw new Exception("Erreur lors de la création de la base de données: " . $conn->error);
        }
        
        // Sélectionner la base de données
        $conn->select_db($db_name);
        
        // Lire le fichier SQL
        $sql_file = __DIR__ . '/database.sql';
        if (!file_exists($sql_file)) {
            throw new Exception("Le fichier de base de données est introuvable: {$sql_file}");
        }
        
        $sql = file_get_contents($sql_file);
        
        // Exécuter les requêtes SQL
        if ($conn->multi_query($sql)) {
            do {
                // Stocker le premier jeu de résultats
                if ($result = $conn->store_result()) {
                    $result->free();
                }
            } while ($conn->more_results() && $conn->next_result());
        }
        
        if ($conn->error) {
            throw new Exception("Erreur lors de l'exécution des requêtes SQL: " . $conn->error);
        }
        
        // Créer l'utilisateur administrateur
        $sql = "INSERT INTO users (username, password, email, role, created_at) VALUES (?, ?, ?, 'admin', NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $admin_username, $admin_password, $admin_email);
        
        if (!$stmt->execute()) {
            throw new Exception("Erreur lors de la création de l'utilisateur administrateur: " . $conn->error);
        }
        
        // Créer le fichier de configuration
        $config_content = "<?php\n";
        $config_content .= "// Configuration de la base de données\n";
        $config_content .= "define('DB_SERVER', '{$db_host}');\n";
        $config_content .= "define('DB_USERNAME', '{$db_user}');\n";
        $config_content .= "define('DB_PASSWORD', '{$db_pass}');\n";
        $config_content .= "define('DB_NAME', '{$db_name}');\n\n";
        $config_content .= "// Configuration de l'application\n";
        $config_content .= "define('SITE_NAME', 'Gestion BTP');\n";
        $config_content .= "define('SITE_URL', 'http://' . \$_SERVER['HTTP_HOST'] . '/btp/');\n\n";
        $config_content .= "// Configuration des e-mails\n";
        $config_content .= "define('MAIL_FROM', 'noreply@votresite.com');\n";
        $config_content .= "define('MAIL_FROM_NAME', SITE_NAME);\n";
        
        if (!file_put_contents(__DIR__ . '/config/config.php', $config_content)) {
            throw new Exception("Impossible d'écrire le fichier de configuration");
        }
        
        // Créer le fichier .htaccess
        $htaccess_content = "# Activer la réécriture d'URL\n";
        $htaccess_content .= "RewriteEngine On\n\n";
        $htaccess_content .= "# Rediriger vers le sous-dossier btp si nécessaire\n";
        $htaccess_content .= "# RewriteBase /btp/\n\n";
        $htaccess_content .= "# Rediriger vers HTTPS\n";
        $htaccess_content .= "# RewriteCond %{HTTPS} off\n";
        $htaccess_content .= "# RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]\n\n";
        $htaccess_content .= "# Rediriger vers public si le fichier n'existe pas\n";
        $htaccess_content .= "RewriteCond %{REQUEST_FILENAME} !-f\n";
        $htaccess_content .= "RewriteCond %{REQUEST_FILENAME} !-d\n";
        $htaccess_content .= "RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]\n";
        
        if (!file_put_contents(__DIR__ . '/.htaccess', $htaccess_content)) {
            throw new Exception("Impossible de créer le fichier .htaccess");
        }
        
        // Afficher le message de succès
        showMessage('Installation terminée avec succès !', 'success');
        showMessage("<strong>Nom d'utilisateur:</strong> {$admin_username}");
        showMessage("<strong>Mot de passe:</strong> " . htmlspecialchars($_POST['admin_password'] ?? 'admin123'));
        showMessage('<a href="index.php" class="btn btn-primary">Accéder à l\'application</a>');
        
        // Désactiver le formulaire
        $form_disabled = true;
        
    } catch (Exception $e) {
        showMessage($e->getMessage(), 'error');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Gestion BTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 2rem 0;
        }
        .install-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
        .step {
            display: flex;
            margin-bottom: 1.5rem;
            align-items: center;
        }
        .step-number {
            width: 30px;
            height: 30px;
            background-color: #0d6efd;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-weight: bold;
        }
        .step-text {
            font-size: 1.1rem;
            font-weight: 500;
        }
        .requirements {
            margin: 1.5rem 0;
        }
        .requirements li {
            padding: 0.5rem 0;
        }
        .requirements .text-success {
            margin-left: 0.5rem;
        }
        .requirements .text-danger {
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="install-container">
            <h1 class="text-center mb-4">Installation de Gestion BTP</h1>
            
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-text">Vérification des prérequis</div>
            </div>
            
            <div class="requirements">
                <ul class="list-unstyled">
                    <?php
                    // Vérifier la version de PHP
                    $php_version = phpversion();
                    $php_ok = version_compare($php_version, '7.4.0', '>=');
                    echo '<li>PHP 7.4.0 ou supérieur: ' . $php_version . ' ';
                    echo $php_ok ? '<span class="text-success">✓</span>' : '<span class="text-danger">✗</span>';
                    echo '</li>';
                    
                    // Vérifier l'extension PDO
                    $pdo_ok = extension_loaded('pdo_mysql');
                    echo '<li>Extension PDO MySQL: ';
                    echo $pdo_ok ? '<span class="text-success">✓ Installée</span>' : '<span class="text-danger">✗ Non installée</span>';
                    echo '</li>';
                    
                    // Vérifier les permissions des dossiers
                    $writable_folders = ['uploads', 'config'];
                    foreach ($writable_folders as $folder) {
                        $path = __DIR__ . '/' . $folder;
                        $is_writable = is_writable($path);
                        echo '<li>Dossier ' . $folder . ' accessible en écriture: ';
                        echo $is_writable ? '<span class="text-success">✓ Oui</span>' : '<span class="text-danger">✗ Non</span>';
                        echo '</li>';
                    }
                    
                    // Vérifier si le fichier de configuration existe déjà
                    $config_exists = file_exists(__DIR__ . '/config/config.php');
                    if ($config_exists) {
                        echo '<li>Le fichier de configuration existe déjà: <span class="text-warning">⚠ Il sera écrasé</span></li>';
                    }
                    
                    // Vérifier si la base de données existe déjà
                    if (isset($db_name) && $conn) {
                        $db_exists = $conn->query("SHOW DATABASES LIKE '{$db_name}'")->num_rows > 0;
                        if ($db_exists) {
                            echo '<li>La base de données existe déjà: <span class="text-warning">⚠ Elle sera réinitialisée</span></li>';
                        }
                    }
                    ?>
                </ul>
                
                <?php if (!$php_ok || !$pdo_ok): ?>
                    <div class="alert alert-danger">
                        Certains prérequis ne sont pas satisfaits. Veuillez corriger ces problèmes avant de continuer.
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if ($php_ok && $pdo_ok): ?>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-text">Configuration de la base de données</div>
                </div>
                
                <form method="post" action="" <?php echo isset($form_disabled) && $form_disabled ? 'style="display:none;"' : ''; ?>>
                    <div class="mb-3">
                        <label for="db_host" class="form-label">Serveur de base de données</label>
                        <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required>
                    </div>
                    <div class="mb-3">
                        <label for="db_name" class="form-label">Nom de la base de données</label>
                        <input type="text" class="form-control" id="db_name" name="db_name" value="btp_management" required>
                    </div>
                    <div class="mb-3">
                        <label for="db_user" class="form-label">Nom d'utilisateur de la base de données</label>
                        <input type="text" class="form-control" id="db_user" name="db_user" value="root" required>
                    </div>
                    <div class="mb-3">
                        <label for="db_pass" class="form-label">Mot de passe de la base de données</label>
                        <input type="password" class="form-control" id="db_pass" name="db_pass">
                    </div>
                    
                    <div class="step mt-4">
                        <div class="step-number">3</div>
                        <div class="step-text">Compte administrateur</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="admin_username" class="form-label">Nom d'utilisateur administrateur</label>
                        <input type="text" class="form-control" id="admin_username" name="admin_username" value="admin" required>
                    </div>
                    <div class="mb-3">
                        <label for="admin_email" class="form-label">E-mail administrateur</label>
                        <input type="email" class="form-control" id="admin_email" name="admin_email" value="admin@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="admin_password" class="form-label">Mot de passe administrateur</label>
                        <input type="password" class="form-control" id="admin_password" name="admin_password" value="admin123" required>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Installer</button>
                    </div>
                </form>
            <?php endif; ?>
            
            <?php if (isset($form_disabled) && $form_disabled): ?>
                <div class="alert alert-success">
                    <h4 class="alert-heading">Installation réussie !</h4>
                    <p>L'application a été installée avec succès. Voici vos informations de connexion :</p>
                    <hr>
                    <p class="mb-0">
                        <strong>URL d'administration :</strong> <a href="index.php">Accéder au tableau de bord</a><br>
                        <strong>Nom d'utilisateur :</strong> <?php echo htmlspecialchars($admin_username); ?><br>
                        <strong>Mot de passe :</strong> *********<br>
                    </p>
                    <div class="mt-3">
                        <div class="alert alert-warning">
                            <strong>Sécurité :</strong> Pour des raisons de sécurité, il est fortement recommandé de supprimer ce fichier d'installation.
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
