<?php
require_once __DIR__ . '/../config/init.php';

try {
    // Désactiver temporairement la vérification des clés étrangères
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    
    // Requête de création de la table tasks
    $sql = "
    CREATE TABLE IF NOT EXISTS `tasks` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(255) NOT NULL,
      `description` text,
      `projet_id` int(11) DEFAULT NULL,
      `due_date` date NOT NULL,
      `priority` enum('low','medium','high') NOT NULL DEFAULT 'medium',
      `status` enum('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
      `assigned_to` int(11) DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `created_by` int(11) DEFAULT NULL,
      PRIMARY KEY (`id`),
      KEY `projet_id` (`projet_id`),
      KEY `assigned_to` (`assigned_to`),
      KEY `created_by` (`created_by`),
      CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`projet_id`) REFERENCES `projets` (`id`) ON DELETE SET NULL,
      CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
      CONSTRAINT `tasks_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    
    // Exécuter la requête
    $pdo->exec($sql);
    
    // Réactiver la vérification des clés étrangères
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    
    echo "La table 'tasks' a été créée avec succès !";
    
} catch (PDOException $e) {
    echo "Erreur lors de la création de la table : " . $e->getMessage();
    echo "<br>Code d'erreur : " . $e->getCode();
}
