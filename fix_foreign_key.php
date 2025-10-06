<?php
require_once __DIR__ . '/config/init.php';

try {
    // Récupérer le nom de la contrainte de clé étrangère existante
    $sql = "
        SELECT CONSTRAINT_NAME 
        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = 'materiaux'
        AND COLUMN_NAME = 'fournisseur_id'
        AND REFERENCED_TABLE_NAME = 'fournisseurs'
    ";
    
    $stmt = $pdo->query($sql);
    $constraint = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$constraint) {
        die("Aucune contrainte de clé étrangère trouvée sur materiaux.fournisseur_id pointant vers fournisseurs.\n");
    }
    
    $constraintName = $constraint['CONSTRAINT_NAME'];
    
    echo "Contrainte trouvée : $constraintName\n";
    echo "\nExécutez les requêtes SQL suivantes dans votre gestionnaire de base de données :\n";
    echo "\n-- Supprimer l'ancienne contrainte\n";
    echo "ALTER TABLE materiaux DROP FOREIGN KEY `$constraintName`;\n\n";
    
    echo "-- Ajouter la nouvelle contrainte\n";
    echo "ALTER TABLE materiaux \n";
    echo "ADD CONSTRAINT fk_materiaux_suppliers \n";
    echo "FOREIGN KEY (fournisseur_id) REFERENCES suppliers(id);\n";
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
