<?php
require_once __DIR__ . '/config/init.php';

try {
    // Récupérer la structure de la table materiaux
    $stmt = $pdo->query("DESCRIBE materiaux");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Structure de la table materiaux :\n";
    print_r($columns);
    
    // Vérifier si la table suppliers existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'suppliers'");
    $suppliersTableExists = $stmt->rowCount() > 0;
    
    echo "\nLa table 'suppliers' existe : " . ($suppliersTableExists ? 'Oui' : 'Non') . "\n";
    
    // Afficher le contenu de la table suppliers
    if ($suppliersTableExists) {
        $stmt = $pdo->query("SELECT * FROM suppliers");
        $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "\nContenu de la table suppliers :\n";
        print_r($suppliers);
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
