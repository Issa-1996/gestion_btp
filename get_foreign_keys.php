<?php
require_once __DIR__ . '/config/init.php';

try {
    // Afficher toutes les contraintes de clé étrangère pour la table materiaux
    $sql = "
        SELECT 
            CONSTRAINT_NAME,
            COLUMN_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM 
            INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE 
            TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'materiaux'
            AND REFERENCED_TABLE_NAME IS NOT NULL
    ";
    
    $stmt = $pdo->query($sql);
    $constraints = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($constraints)) {
        echo "Aucune contrainte de clé étrangère trouvée pour la table 'materiaux'.\n";
    } else {
        echo "=== Contraintes de clé étrangère pour la table 'materiaux' ===\n";
        foreach ($constraints as $constraint) {
            echo "- {$constraint['CONSTRAINT_NAME']}: {$constraint['COLUMN_NAME']} -> {$constraint['REFERENCED_TABLE_NAME']}({$constraint['REFERENCED_COLUMN_NAME']})\n";
        }
    }
    
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
