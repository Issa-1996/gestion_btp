-- Migration pour ajouter la colonne 'type' à la table categories si elle n'existe pas
ALTER TABLE `categories` 
ADD COLUMN IF NOT EXISTS `type` VARCHAR(50) DEFAULT 'depense' COMMENT 'Type de catégorie (ex: depense, revenu, etc.)' AFTER `description`;
