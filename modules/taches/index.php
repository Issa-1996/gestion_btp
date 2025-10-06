<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Récupérer la liste des tâches avec logs détaillés
error_log('Début de la récupération des tâches...');
$query = "SELECT t.*, p.name as projet_nom, 
          COALESCE(u.username, 'Non assigné') as assigne_nom 
          FROM tasks t 
          LEFT JOIN projets p ON t.projet_id = p.id 
          LEFT JOIN users u ON t.assigned_to = u.id 
          ORDER BY t.due_date ASC";

error_log('Requête SQL : ' . $query);
$tasks = [];
try {
    $stmt = $pdo->query($query);
    if ($stmt === false) {
        throw new PDOException('Échec de la préparation de la requête');
    }
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log('Nombre de tâches récupérées : ' . count($tasks));
} catch (PDOException $e) {
    error_log('ERREUR DÉTAILLÉE lors de la récupération des tâches :');
    error_log('Message : ' . $e->getMessage());
    error_log('Code : ' . $e->getCode());
    error_log('Fichier : ' . $e->getFile());
    error_log('Ligne : ' . $e->getLine());
    error_log('Trace : ' . $e->getTraceAsString());
    
    $_SESSION['error'] = 'Une erreur est survenue lors du chargement des tâches : ' . $e->getMessage();
}

// Inclure l'en-tête
include '../../templates/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Liste des tâches</h1>
        <a href="ajouter.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvelle tâche
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php 
            echo $_SESSION['success'];
            unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php 
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <?php if (empty($tasks)): ?>
                <div class="alert alert-info mb-0">Aucune tâche n'a été trouvée.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Titre</th>
                                <th>Projet</th>
                                <th>Date d'échéance</th>
                                <th>Priorité</th>
                                <th>Statut</th>
                                <th>Assigné à</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $task): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($task['id']); ?></td>
                                    <td><?php echo htmlspecialchars($task['title']); ?></td>
                                    <td><?php echo htmlspecialchars($task['projet_nom'] ?? 'Non assigné'); ?></td>
                                    <td><?php echo !empty($task['due_date']) ? date('d/m/Y', strtotime($task['due_date'])) : '-'; ?></td>
                                    <td>
                                        <?php
                                        $priorityClass = '';
                                        switch ($task['priority']) {
                                            case 'high':
                                                $priorityClass = 'danger';
                                                $priorityText = 'Haute';
                                                break;
                                            case 'medium':
                                                $priorityClass = 'warning';
                                                $priorityText = 'Moyenne';
                                                break;
                                            default:
                                                $priorityClass = 'info';
                                                $priorityText = 'Basse';
                                        }
                                        ?>
                                        <span class="badge bg-<?php echo $priorityClass; ?>">
                                            <?php echo $priorityText; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = '';
                                        switch ($task['status']) {
                                            case 'completed':
                                                $statusClass = 'success';
                                                $statusText = 'Terminée';
                                                break;
                                            case 'in_progress':
                                                $statusClass = 'primary';
                                                $statusText = 'En cours';
                                                break;
                                            default:
                                                $statusClass = 'secondary';
                                                $statusText = 'À faire';
                                        }
                                        ?>
                                        <span class="badge bg-<?php echo $statusClass; ?>">
                                            <?php echo $statusText; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($task['assigne_nom'] ?? 'Non assigné'); ?></td>
                                    <td>
                                        <a href="voir.php?id=<?php echo $task['id']; ?>" class="btn btn-sm btn-info" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="modifier.php?id=<?php echo $task['id']; ?>" class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="supprimer.php?id=<?php echo $task['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           title="Supprimer"
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>
