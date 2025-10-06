<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

try {
    // Récupérer la liste des projets avec les informations du client
    $sql = "SELECT p.*, c.name as client_name 
            FROM projets p 
            LEFT JOIN clients c ON p.client_id = c.id 
            ORDER BY p.start_date DESC";
    $stmt = $pdo->query($sql);
    $projets = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des projets : ' . $e->getMessage());
    $error_message = 'Une erreur est survenue lors du chargement des projets.';
    $projets = [];
}
?>

<?php include '../../templates/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des Projets</h1>
        <a href="ajouter.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouveau Projet
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php
            echo $_SESSION['success'];
            unset($_SESSION['success']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <?php if (empty($projets)): ?>
                <div class="alert alert-info">
                    Aucun projet n'a été trouvé.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Client</th>
                                <th>Date de début</th>
                                <th>Date de fin</th>
                                <th>Budget</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projets as $project): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($project['name']); ?></td>
                                    <td><?php echo htmlspecialchars($project['client_name'] ?? 'Non spécifié'); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($project['start_date'])); ?></td>
                                    <td><?php echo !empty($project['end_date']) ? date('d/m/Y', strtotime($project['end_date'])) : '-'; ?></td>
                                    <td><?php echo number_format((float)$project['budget'], 2, ',', ' '); ?> €</td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        switch ($project['status'] ?? '') {
                                            case 'in_progress':
                                                $status_class = 'warning';
                                                $status_text = 'En cours';
                                                break;
                                            case 'completed':
                                                $status_class = 'success';
                                                $status_text = 'Terminé';
                                                break;
                                            case 'on_hold':
                                                $status_class = 'info';
                                                $status_text = 'En attente';
                                                break;
                                            case 'cancelled':
                                                $status_class = 'danger';
                                                $status_text = 'Annulé';
                                                break;
                                            default:
                                                $status_class = 'secondary';
                                                $status_text = 'Non défini';
                                        }
                                        ?>
                                        <span class="badge bg-<?php echo $status_class; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="/btp/modules/projets/voir.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-info" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/btp/modules/projets/modifier.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="/btp/modules/projets/supprimer.php" method="post" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ? Cette action est irréversible.');">
                                                <input type="hidden" name="id" value="<?php echo $project['id']; ?>">
                                                <?php echo csrfField(); ?>
                                                <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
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