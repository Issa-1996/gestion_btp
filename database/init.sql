-- Création de la base de données si elle n'existe pas
CREATE DATABASE IF NOT EXISTS `btp_management` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `btp_management`;

-- Table des projets
CREATE TABLE IF NOT EXISTS `projets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('pending','in_progress','completed','on_hold','cancelled') NOT NULL DEFAULT 'pending',
  `budget` decimal(15,2) DEFAULT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `client_contact` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des matériaux
CREATE TABLE IF NOT EXISTS `materials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `reference` varchar(50) DEFAULT NULL,
  `supplier` varchar(100) DEFAULT NULL,
  `unit` varchar(20) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `stock_quantity` decimal(10,2) NOT NULL DEFAULT '0.00',
  `min_stock_quantity` decimal(10,2) NOT NULL DEFAULT '5.00',
  `location` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reference` (`reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion de données de test pour les projets
INSERT INTO `projets` (`name`, `description`, `start_date`, `end_date`, `status`, `budget`, `client_name`, `client_contact`) VALUES
('Rénovation Immeuble A', 'Rénovation complète de l\'immeuble A', '2025-01-15', '2025-06-30', 'in_progress', 250000.00, 'Société ABC', 'M. Dupont - 01 23 45 67 89'),
('Construction Maison B', 'Construction d\'une maison individuelle', '2025-03-01', '2025-09-15', 'in_progress', 180000.00, 'Famille Martin', 'Mme Martin - 06 12 34 56 78'),
('Aménagement Espace Vert', 'Création d\'un espace vert public', '2025-02-10', '2025-05-20', 'completed', 75000.00, 'Mairie de Paris', 'Service Espaces Verts - 01 98 76 54 32');

-- Insertion de données de test pour les matériaux
INSERT INTO `materials` (`name`, `description`, `reference`, `supplier`, `unit`, `unit_price`, `stock_quantity`, `min_stock_quantity`, `location`) VALUES
('Ciment', 'Sac de ciment 35kg', 'CIM-001', 'Lafarge', 'sac', 8.50, 120.00, 20.00, 'Entrepôt A'),
('Briques', 'Brique rouge 20x10x5cm', 'BRI-001', 'Wienerberger', 'unité', 0.75, 5000.00, 1000.00, 'Zone 1'),
('Tôles galvanisées', 'Tôle acier galvanisé 2x1m', 'TOL-001', 'ArcelorMittal', 'unité', 25.00, 45.00, 15.00, 'Zone 2'),
('Sable', 'Sable de construction', 'SAB-001', 'GSM', 'tonne', 35.00, 8.50, 5.00, 'Extérieur');
