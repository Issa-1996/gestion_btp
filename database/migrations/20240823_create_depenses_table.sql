-- Migration pour la table des dépenses

-- Création de la table depenses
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

-- Insertion de catégories de dépenses par défaut
-- Ces catégories seront insérées si elles n'existent pas déjà
INSERT IGNORE INTO `categories` (`nom`, `description`) VALUES
('Fournitures', 'Achats de fournitures diverses'),
('Sous-traitance', 'Frais de sous-traitance'),
('Loyer', 'Loyer des locaux'),
('Équipement', 'Achats d\'équipement'),
('Déplacements', 'Frais de déplacement'),
('Formation', 'Frais de formation'),
('Autres', 'Autres dépenses diverses');
