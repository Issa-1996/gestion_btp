<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'utilisateur a les droits d'administration
// if ($_SESSION['role'] !== 'admin') {
//     $_SESSION['error'] = 'Accès refusé. Vous n\'avez pas les droits nécessaires.';
//     header('Location: /btp/dashboard.php');
//     exit;
// }

// Vérifier si l'ID de la catégorie est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'Aucune catégorie spécifiée.';
    header('Location: index.php');
    exit;
}

$categorie_id = (int)$_GET['id'];

// Vérifier si la catégorie existe et n'est pas utilisée
try {
    // Démarrer une transaction
    $pdo->beginTransaction();
    
    // Vérifier si la catégorie existe
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$categorie_id]);
    $categorie = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$categorie) {
        throw new Exception('Catégorie non trouvée.');
    }
    
    // Vérifier si la catégorie est utilisée dans des matériaux
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM materiaux WHERE categorie_id = ?");
    $stmt->execute([$categorie_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] > 0) {
        throw new Exception('Impossible de supprimer cette catégorie car elle est utilisée par un ou plusieurs matériaux.');
    }
    
    // Supprimer la catégorie
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$categorie_id]);
    
    // Valider la transaction
    $pdo->commit();
    
    $_SESSION['success'] = 'La catégorie a été supprimée avec succès.';
    
} catch (Exception $e) {
    // Annuler la transaction en cas d'erreur
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    $_SESSION['error'] = 'Erreur lors de la suppression de la catégorie : ' . $e->getMessage();
}

// Rediriger vers la liste des catégories
header('Location: index.php');
exit;
