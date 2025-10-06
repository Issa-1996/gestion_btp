<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'ID du fournisseur est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'ID du fournisseur invalide.';
    header('Location: index.php');
    exit;
}

$supplier_id = (int)$_GET['id'];

try {
    // Vérifier si le fournisseur existe
    $stmt = $pdo->prepare("SELECT name FROM suppliers WHERE id = ?");
    $stmt->execute([$supplier_id]);
    $supplier = $stmt->fetch();
    
    if (!$supplier) {
        $_SESSION['error'] = 'Fournisseur non trouvé.';
        header('Location: index.php');
        exit;
    }
    
    // Vérifier si le fournisseur est utilisé dans des matériaux
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM materiaux WHERE fournisseur_id = ?");
    $stmt->execute([$supplier_id]);
    $count = $stmt->fetch()['count'];
    
    if ($count > 0) {
        $_SESSION['error'] = 'Impossible de supprimer ce fournisseur car il est utilisé dans ' . $count . ' matériau(x).';
        header('Location: index.php');
        exit;
    }
    
    // Vérifier si le fournisseur est utilisé dans des approvisionnements
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM approvisionnements WHERE fournisseur_id = ?");
    $stmt->execute([$supplier_id]);
    $count = $stmt->fetch()['count'];
    
    if ($count > 0) {
        $_SESSION['error'] = 'Impossible de supprimer ce fournisseur car il est lié à ' . $count . ' approvisionnement(s).';
        header('Location: index.php');
        exit;
    }
    
    // Supprimer le fournisseur
    $stmt = $pdo->prepare("DELETE FROM suppliers WHERE id = ?");
    
    if ($stmt->execute([$supplier_id])) {
        $_SESSION['success'] = 'Le fournisseur a été supprimé avec succès.';
    } else {
        $_SESSION['error'] = 'Une erreur est survenue lors de la suppression du fournisseur.';
    }
    
} catch (PDOException $e) {
    error_log('Erreur lors de la suppression du fournisseur : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors de la suppression du fournisseur.';
}

header('Location: index.php');
exit;
?>
