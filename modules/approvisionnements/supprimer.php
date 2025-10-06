<?php
require_once __DIR__ . '/../../config/init.php';

// VÃ©rifier si l'utilisateur est connectÃ©
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

// VÃ©rifier si l'ID de l'approvisionnement est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Identifiant d'approvisionnement invalide.";
    header('Location: /btp/modules/approvisionnements/');
    exit;
}

$approvisionnementId = (int)$_GET['id'];

try {
    // VÃ©rifier d'abord si l'approvisionnement existe
    $query = "
        SELECT a.*, m.nom as materiel_nom, f.name as fournisseur_nom, 
               m.quantite_stock as stock_actuel
        FROM approvisionnements a
        LEFT JOIN materiaux m ON a.materiel_id = m.id
        LEFT JOIN suppliers f ON a.fournisseur_id = f.id
        WHERE a.id = ?
    ";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([$approvisionnementId]);
    
    if ($stmt->rowCount() === 0) {
        $_SESSION['error'] = "Approvisionnement introuvable.";
    } else {
        $approvisionnement = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // VÃ©rifier si la quantitÃ© en stock est suffisante avant de supprimer
        if ($approvisionnement['stock_actuel'] < $approvisionnement['quantite']) {
            $_SESSION['error'] = "Impossible de supprimer cet approvisionnement. Le stock actuel (" . 
                               $approvisionnement['stock_actuel'] . 
                               ") est infÃ©rieur Ã  la quantitÃ© Ã  supprimer (" . 
                               $approvisionnement['quantite'] . ").";
        } else {
            // Commencer une transaction
            $pdo->beginTransaction();
            
            try {
                // Mettre Ã  jour le stock du matÃ©riau (soustraire la quantitÃ©)
                $updateQuery = "
                    UPDATE materiaux 
                    SET quantite_stock = quantite_stock - :quantite,
                        updated_at = NOW()
                    WHERE id = :materiel_id
                ";
                
                $updateStmt = $pdo->prepare($updateQuery);
                $updateStmt->bindValue(':quantite', $approvisionnement['quantite'], PDO::PARAM_INT);
                $updateStmt->bindValue(':materiel_id', $approvisionnement['materiel_id'], PDO::PARAM_INT);
                
                if (!$updateStmt->execute()) {
                    $errorInfo = $updateStmt->errorInfo();
                    throw new Exception("Erreur lors de la mise Ã  jour du stock: " . ($errorInfo[2] ?? 'Erreur inconnue'));
                }
                
                // Supprimer l'approvisionnement
                $deleteQuery = "DELETE FROM approvisionnements WHERE id = :id";
                $deleteStmt = $pdo->prepare($deleteQuery);
                $deleteStmt->bindValue(':id', $approvisionnementId, PDO::PARAM_INT);
                
                if (!$deleteStmt->execute()) {
                    $errorInfo = $deleteStmt->errorInfo();
                    throw new Exception("Erreur lors de la suppression de l'approvisionnement: " . ($errorInfo[2] ?? 'Erreur inconnue'));
                }
                
                // Valider la transaction
                $pdo->commit();
                
                $_SESSION['success'] = "L'approvisionnement a Ã©tÃ© supprimÃ© avec succÃ¨s et le stock a Ã©tÃ© mis Ã  jour.";
                
            } catch (Exception $e) {
                // Annuler la transaction en cas d'erreur
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log("ERREUR SUPPRESSION APPROVISIONNEMENT [ID: $approvisionnementId]: " . $e->getMessage());
                $_SESSION['error'] = "Erreur lors de la suppression de l'approvisionnement: " . $e->getMessage();
                
                // Journalisation supplÃ©mentaire pour le dÃ©bogage
                error_log("DÃ©tails de l'approvisionnement: " . print_r($approvisionnement, true));
            }
        }
    }
} catch (PDOException $e) {
    error_log("ERREUR SUPPRESSION APPROVISIONNEMENT: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue lors de la suppression de l'approvisionnement.";
}

// Rediriger vers la liste des approvisionnements
header('Location: /btp/modules/approvisionnements/');
exit;
