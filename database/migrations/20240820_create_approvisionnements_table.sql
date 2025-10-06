-- Création de la table approvisionnements
CREATE TABLE IF NOT EXISTS `approvisionnements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fournisseur_id` int(11) NOT NULL,
  `materiel_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `date_approvisionnement` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fournisseur_id` (`fournisseur_id`),
  KEY `materiel_id` (`materiel_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `approvisionnements_ibfk_1` FOREIGN KEY (`fournisseur_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `approvisionnements_ibfk_2` FOREIGN KEY (`materiel_id`) REFERENCES `materiaux` (`id`) ON DELETE CASCADE,
  CONSTRAINT `approvisionnements_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
