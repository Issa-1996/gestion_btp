<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'ID de la tâche est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'Identifiant de tâche invalide.';
    header('Location: index.php');
    exit;
}

$task_id = (int)$_GET['id'];

// Vérifier si la tâche existe
try {
    $stmt = $pdo->prepare("SELECT id FROM tasks WHERE id = ?");
    $stmt->execute([$task_id]);
    
    if (!$stmt->fetch()) {
        $_SESSION['error'] = 'Tâche non trouvée.';
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    error_log('Erreur lors de la vérification de la tâche : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors de la vérification de la tâche.';
    header('Location: index.php');
    exit;
}

// Supprimer la tâche
try {
    $pdo->beginTransaction();
    
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $result = $stmt->execute([$task_id]);
    
    if ($result && $stmt->rowCount() > 0) {
        $pdo->commit();
        $_SESSION['success'] = 'La tâche a été supprimée avec succès.';
    } else {
        throw new Exception("Aucune tâche n'a été supprimée.");
    }
    
} catch (Exception $e) {
    $pdo->rollBack();
    error_log('Erreur lors de la suppression de la tâche : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors de la suppression de la tâche : ' . $e->getMessage();
}

header('Location: index.php');
exit;
