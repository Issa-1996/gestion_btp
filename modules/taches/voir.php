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
$task = null;

// Récupérer les détails de la tâche
try {
    $stmt = $pdo->prepare("
        SELECT t.*, p.name as projet_name, 
               u.first_name as assigne_first_name, u.last_name as assigne_last_name,
               uc.first_name as createur_first_name, uc.last_name as createur_last_name
        FROM tasks t
        LEFT JOIN projets p ON t.projet_id = p.id
        LEFT JOIN users u ON t.assigned_to = u.id
        LEFT JOIN users uc ON t.created_by = uc.id
        WHERE t.id = ?
    ");
    $stmt->execute([$task_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$task) {
        $_SESSION['error'] = 'Tâche non trouvée.';
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    error_log('Erreur lors de la récupération de la tâche : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors de la récupération des détails de la tâche.';
    header('Location: index.php');
    exit;
}

// Inclure l'en-tête
include '../../templates/header.php';

// Fonction pour formater la date
function formatDate($date) {
    if (empty($date)) return '-';
    $dateObj = new DateTime($date);
    return $dateObj->format('d/m/Y H:i');
}

// Fonction pour obtenir le libellé de la priorité
function getPriorityLabel($priority) {
    switch ($priority) {
        case 'high': return ['Haute', 'danger'];
        case 'medium': return ['Moyenne', 'warning'];
        default: return ['Basse', 'info'];
    }
}

// Fonction pour obtenir le libellé du statut
function getStatusLabel($status) {
    switch ($status) {
        case 'completed': return ['Terminée', 'success'];
        case 'in_progress': return ['En cours', 'primary'];
        default: return ['À faire', 'secondary'];
    }
}

list($priorityText, $priorityClass) = getPriorityLabel($task['priority']);
list($statusText, $statusClass) = getStatusLabel($task['status']);
?>

<div class="container">
    <div class="mb-4">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Détails de la tâche #<?php echo $task['id']; ?></h1>
        <div>
            <a href="modifier.php?id=<?php echo $task['id']; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php 
            echo $_SESSION['success'];
            unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h2 class="h5 mb-0"><?php echo htmlspecialchars($task['title']); ?></h2>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Description</h5>
                    <p class="card-text">
                        <?php echo nl2br(htmlspecialchars($task['description'] ?: 'Aucune description fournie.')); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h3 class="h6 mb-0">Détails</h3>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Statut</span>
                            <span class="badge bg-<?php echo $statusClass; ?>">
                                <?php echo $statusText; ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Priorité</span>
                            <span class="badge bg-<?php echo $priorityClass; ?>">
                                <?php echo $priorityText; ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Date d'échéance</span>
                            <span><?php echo formatDate($task['due_date']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Projet</span>
                            <span>
                                <?php if ($task['projet_id']): ?>
                                    <a href="../projets/voir.php?id=<?php echo $task['projet_id']; ?>">
                                        <?php echo htmlspecialchars($task['projet_name'] ?? 'Projet sans nom'); ?>
                                    </a>
                                <?php else: ?>
                                    Non assigné
                                <?php endif; ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Assigné à</span>
                            <span>
                                <?php if ($task['assigned_to'] && !empty($task['assigne_first_name'])): ?>
                                    <?php echo htmlspecialchars(($task['assigne_first_name'] ?? '') . ' ' . ($task['assigne_last_name'] ?? '')); ?>
                                <?php else: ?>
                                    Non assigné
                                <?php endif; ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Créée le</span>
                            <span><?php echo formatDate($task['created_at']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Dernière mise à jour</span>
                            <span><?php echo formatDate($task['updated_at']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Créée par</span>
                            <span>
                                <?php if ($task['created_by'] && !empty($task['createur_first_name'])): ?>
                                    <?php echo htmlspecialchars(($task['createur_first_name'] ?? '') . ' ' . ($task['createur_last_name'] ?? '')); ?>
                                <?php else: ?>
                                    Système
                                <?php endif; ?>
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>
