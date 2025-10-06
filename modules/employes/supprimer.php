<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

// Vérifier si l'ID de l'employé est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Identifiant d'employé invalide.";
    header('Location: /btp/modules/employes/');
    exit;
}

$employeId = (int)$_GET['id'];

try {
    // Vérifier d'abord si l'employé existe
    $stmt = $pdo->prepare("SELECT id, nom, prenom FROM employes WHERE id = ?");
    $stmt->execute([$employeId]);
    
    if ($stmt->rowCount() === 0) {
        $_SESSION['error'] = "Employé introuvable.";
    } else {
        $employe = $stmt->fetch();
        $nomComplet = htmlspecialchars($employe['prenom'] . ' ' . $employe['nom']);
        
        // Vérifier si l'employé a des tâches associées
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE assigned_to = ?");
        $stmt->execute([$employeId]);
        $tacheCount = $stmt->fetchColumn();
        
        if ($tacheCount > 0) {
            $_SESSION['error'] = "Impossible de supprimer l'employé $nomComplet car $tacheCount tâche(s) lui sont associée(s).";
        } else {
            // Supprimer l'employé
            $stmt = $pdo->prepare("DELETE FROM employes WHERE id = ?");
            $stmt->execute([$employeId]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['success'] = "L'employé $nomComplet a été supprimé avec succès.";
            } else {
                $_SESSION['error'] = "Une erreur est survenue lors de la suppression de l'employé $nomComplet.";
            }
        }
    }
} catch (PDOException $e) {
    error_log("ERREUR SUPPRESSION EMPLOYE: " . $e->getMessage());
    
    // En mode développement, afficher plus de détails
    if (defined('DEBUG_MODE') && DEBUG_MODE) {
        $_SESSION['error'] = "Erreur lors de la suppression : " . $e->getMessage();
    } else {
        $_SESSION['error'] = "Une erreur est survenue lors de la suppression de l'employé.";
    }
}

// Rediriger vers la liste des employés
header('Location: /btp/modules/employes/');
exit;
