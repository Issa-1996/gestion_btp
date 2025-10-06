<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

// Vérifier si l'ID du client est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Identifiant de client invalide.";
    header('Location: /btp/modules/clients/');
    exit;
}

$clientId = (int)$_GET['id'];

try {
    // Vérifier d'abord si le client existe
    $stmt = $pdo->prepare("SELECT id FROM clients WHERE id = ?");
    $stmt->execute([$clientId]);
    
    if ($stmt->rowCount() === 0) {
        $_SESSION['error'] = "Client introuvable.";
    } else {
        // Vérifier si le client a des projets associés
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM projets WHERE client_id = ?");
        $stmt->execute([$clientId]);
        $projetCount = $stmt->fetchColumn();
        
        if ($projetCount > 0) {
            $_SESSION['error'] = "Impossible de supprimer ce car $projetCount projet(s) y sont associé(s).";
        } else {
            // Supprimer le client
            $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
            $stmt->execute([$clientId]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['success'] = "Le client a été supprimé avec succès.";
            } else {
                $_SESSION['error'] = "Une erreur est survenue lors de la suppression du client.";
            }
        }
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Une erreur est survenue : " . $e->getMessage();
}

// Rediriger vers la liste des clients
header('Location: /btp/modules/clients/');
exit;
?>
