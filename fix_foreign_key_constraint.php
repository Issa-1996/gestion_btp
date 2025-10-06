<?php
require_once __DIR__ . '/config/init.php';

try {
    // Désactiver temporairement la vérification des clés étrangères
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    // 1. Supprimer l'ancienne contrainte si elle existe
    echo "Suppression de l'ancienne contrainte de clé étrangère...\n";
    $pdo->exec("ALTER TABLE `materiaux` DROP FOREIGN KEY `materiaux_ibfk_2`");
    
    // 2. Ajouter la nouvelle contrainte
    echo "Création de la nouvelle contrainte de clé étrangère...\n";
    $pdo->exec("ALTER TABLE `materiaux` 
                ADD CONSTRAINT `fk_materiaux_suppliers` 
                FOREIGN KEY (`fournisseur_id`) 
                REFERENCES `suppliers`(`id`)
                ON DELETE SET NULL
                ON UPDATE CASCADE");
    
    // Réactiver la vérification des clés étrangères
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    echo "La contrainte de clé étrangère a été mise à jour avec succès.\n";
    
    // Vérifier que la contrainte a bien été mise à jour
    $stmt = $pdo->query("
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
            AND COLUMN_NAME = 'fournisseur_id'
    ");
    
    $constraint = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "\n=== Nouvelle contrainte de clé étrangère ===\n";
    if ($constraint) {
        echo "- Nom: {$constraint['CONSTRAINT_NAME']}\n";
        echo "- Colonne: {$constraint['COLUMN_NAME']}\n";
        echo "- Table référencée: {$constraint['REFERENCED_TABLE_NAME']}.{$constraint['REFERENCED_COLUMN_NAME']}\n";
    } else {
        echo "Aucune contrainte trouvée sur la colonne fournisseur_id.\n";
    }
    
} catch (PDOException $e) {
    // En cas d'erreur, on s'assure de réactiver la vérification des clés étrangères
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}
?>
