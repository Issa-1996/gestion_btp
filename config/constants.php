<?php
/**
 * Fichier de constantes pour l'application
 * Contient les valeurs énumérées utilisées dans différents modules
 */

// Mode débogage - À désactiver en production
define('DEBUG_MODE', true);

// Rôles des utilisateurs
define('ROLE_ADMIN', 'admin');
define('ROLE_MANAGER', 'manager');
define('ROLE_USER', 'user');

// Statuts des tâches
define('TASK_STATUS_PENDING', 'pending');
define('TASK_STATUS_IN_PROGRESS', 'in_progress');
define('TASK_STATUS_COMPLETED', 'completed');

// Priorités des tâches
define('TASK_PRIORITY_LOW', 'low');
define('TASK_PRIORITY_MEDIUM', 'medium');
define('TASK_PRIORITY_HIGH', 'high');

// Tableau des statuts de tâche avec leur libellé
define('TASK_STATUSES', [
    TASK_STATUS_PENDING => 'À faire',
    TASK_STATUS_IN_PROGRESS => 'En cours',
    TASK_STATUS_COMPLETED => 'Terminée'
]);

// Tableau des priorités de tâche avec leur libellé et classe CSS
define('TASK_PRIORITIES', [
    TASK_PRIORITY_LOW => ['label' => 'Basse', 'class' => 'info'],
    TASK_PRIORITY_MEDIUM => ['label' => 'Moyenne', 'class' => 'warning'],
    TASK_PRIORITY_HIGH => ['label' => 'Haute', 'class' => 'danger']
]);

// Tableau des rôles avec leur libellé
define('USER_ROLES', [
    ROLE_ADMIN => 'Administrateur',
    ROLE_MANAGER => 'Responsable',
    ROLE_USER => 'Utilisateur'
]);
