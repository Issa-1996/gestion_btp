<?php
// Activer l'affichage des erreurs PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure le fichier de configuration
require_once __DIR__ . '/config/init.php';

// Vérifier si l'utilisateur est connecté
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Veuillez vous connecter d'abord.");
}

// Tester la connexion à la base de données
try {
    $pdo->query("SELECT 1");
    echo "Connexion à la base de données réussie.<br>";
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Tester la récupération des catégories
try {
    $categories = $pdo->query("SELECT id, nom FROM categories ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    echo "Récupération des catégories réussie (" . count($categories) . " catégories trouvées).<br>";
} catch (PDOException $e) {
    echo "Erreur lors de la récupération des catégories : " . $e->getMessage() . "<br>";
}

// Tester la récupération des fournisseurs
try {
    $fournisseurs = $pdo->query("SELECT id, nom FROM suppliers ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    echo "Récupération des fournisseurs réussie (" . count($fournisseurs) . " fournisseurs trouvés).<br>";
} catch (PDOException $e) {
    echo "Erreur lors de la récupération des fournisseurs : " . $e->getMessage() . "<br>";
}

// Vérifier si le fichier ajouter.php est accessible
$ajouter_path = __DIR__ . '/modules/materiaux/ajouter.php';
if (file_exists($ajouter_path)) {
    echo "Le fichier ajouter.php existe et est accessible.<br>";
    
    // Vérifier les permissions du fichier
    $perms = fileperms($ajouter_path);
    echo "Permissions du fichier : " . substr(sprintf('%o', $perms), -4) . "<br>";
    
    // Vérifier si le fichier est lisible
    if (is_readable($ajouter_path)) {
        echo "Le fichier est lisible.<br>";
    } else {
        echo "Le fichier n'est pas lisible. Vérifiez les permissions.<br>";
    }
} else {
    echo "Le fichier ajouter.php n'existe pas à l'emplacement attendu : $ajouter_path<br>";
}

// Vérifier si le fichier header.php est accessible
$header_path = __DIR__ . '/templates/header.php';
if (file_exists($header_path)) {
    echo "Le fichier header.php existe et est accessible.<br>";
} else {
    echo "Le fichier header.php n'existe pas à l'emplacement attendu : $header_path<br>";
}

// Vérifier si le fichier footer.php est accessible
$footer_path = __DIR__ . '/templates/footer.php';
if (file_exists($footer_path)) {
    echo "Le fichier footer.php existe et est accessible.<br>";
} else {
    echo "Le fichier footer.php n'existe pas à l'emplacement attendu : $footer_path<br>";
}

// Vérifier si le fichier init.php contient des erreurs
$init_path = __DIR__ . '/config/init.php';
if (file_exists($init_path)) {
    $init_content = file_get_contents($init_path);
    if (strpos($init_content, '<?php') === false) {
        echo "Attention : Le fichier init.php ne commence pas par la balise PHP d'ouverture.<br>";
    }
}
?>
