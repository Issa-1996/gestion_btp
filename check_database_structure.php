<?php
require_once __DIR__ . '/config/init.php';

echo "Vérification de la structure de la base de données...\n";

try {
    // Vérifier si la table categories existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'categories'");
    if ($stmt->rowCount() === 0) {
        echo "La table 'categories' n'existe pas. Création en cours...\n";
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `categories` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `nom` varchar(100) NOT NULL,
                `description` text DEFAULT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                PRIMARY KEY (`id`),
                UNIQUE KEY `nom` (`nom`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        ");
        echo "Table 'categories' créée avec succès.\n";
    }

    // Vérifier si la colonne 'type' existe dans la table categories
    $stmt = $pdo->query("SHOW COLUMNS FROM `categories` LIKE 'type'");
    if ($stmt->rowCount() === 0) {
        echo "La colonne 'type' n'existe pas dans la table 'categories'. Ajout en cours...\n";
        $pdo->exec("
            ALTER TABLE `categories` 
            ADD COLUMN `type` VARCHAR(50) DEFAULT 'depense' 
            COMMENT 'Type de catégorie (ex: depense, revenu, etc.)' 
            AFTER `description`
        ");
        echo "Colonne 'type' ajoutée avec succès.\n";
    }

    // Vérifier si la table depenses existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'depenses'");
    if ($stmt->rowCount() === 0) {
        echo "La table 'depenses' n'existe pas. Création en cours...\n";
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `depenses` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `date_depense` date NOT NULL,
                `montant` decimal(10,2) NOT NULL,
                `description` text NOT NULL,
                `categorie_id` int(11) DEFAULT NULL,
                `projet_id` int(11) DEFAULT NULL,
                `fournisseur_id` int(11) DEFAULT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `fk_depense_categorie` (`categorie_id`),
                KEY `fk_depense_projet` (`projet_id`),
                KEY `fk_depense_fournisseur` (`fournisseur_id`),
                CONSTRAINT `fk_depense_categorie` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
                CONSTRAINT `fk_depense_fournisseur` FOREIGN KEY (`fournisseur_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
                CONSTRAINT `fk_depense_projet` FOREIGN KEY (`projet_id`) REFERENCES `projets` (`id`) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        ");
        echo "Table 'depenses' créée avec succès.\n";
    }

    // Insérer les catégories par défaut si elles n'existent pas
    $categories = [
        'Fournitures' => 'Achats de fournitures diverses',
        'Sous-traitance' => 'Frais de sous-traitance',
        'Loyer' => 'Loyer des locaux',
        'Équipement' => 'Achats d\'équipement',
        'Déplacements' => 'Frais de déplacement',
        'Formation' => 'Frais de formation',
        'Autres' => 'Autres dépenses diverses'
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO `categories` (`nom`, `description`) VALUES (?, ?)");
    
    foreach ($categories as $nom => $description) {
        $stmt->execute([$nom, $description]);
    }
    
    echo "Vérification et mise à jour de la base de données terminées avec succès.\n";

} catch (PDOException $e) {
    echo "Erreur lors de la mise à jour de la base de données: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Vous pouvez maintenant accéder au module des dépenses.\n";
