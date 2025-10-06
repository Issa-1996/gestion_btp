<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier si la table suppliers existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'suppliers'");
    if ($stmt->rowCount() === 0) {
        die("La table 'suppliers' n'existe pas dans la base de données.");
    }
    
    // Compter le nombre de fournisseurs
    $count = $pdo->query("SELECT COUNT(*) as count FROM suppliers")->fetch(PDO::FETCH_ASSOC);
    echo "Nombre de fournisseurs dans la table 'suppliers' : " . $count['count'] . "\n";
    
    // Afficher les premiers fournisseurs
    $suppliers = $pdo->query("SELECT id, nom FROM suppliers LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nExemple de fournisseurs :\n";
    foreach ($suppliers as $supplier) {
        echo "- ID: " . $supplier['id'] . ", Nom: " . $supplier['nom'] . "\n";
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
