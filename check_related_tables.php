<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier la table users
    echo "=== Table users ===\n";
    $usersCount = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch(PDO::FETCH_ASSOC);
    echo "Nombre d'utilisateurs : " . $usersCount['count'] . "\n";
    
    if ($usersCount['count'] > 0) {
        $firstUser = $pdo->query("SELECT * FROM users LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        echo "Premier utilisateur :\n";
        print_r($firstUser);
    } else {
        echo "Aucun utilisateur trouvé dans la table users.\n";
    }
    
    echo "\n=== Table projets ===\n";
    $projetsCount = $pdo->query("SELECT COUNT(*) as count FROM projets")->fetch(PDO::FETCH_ASSOC);
    echo "Nombre de projets : " . $projetsCount['count'] . "\n";
    
    if ($projetsCount['count'] > 0) {
        $firstProjet = $pdo->query("SELECT * FROM projets LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        echo "Premier projet :\n";
        print_r($firstProjet);
    } else {
        echo "Aucun projet trouvé dans la table projets.\n";
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
}
?>
