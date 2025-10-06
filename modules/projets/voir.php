<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'ID du projet est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID de projet non valide.";
    header('Location: index.php');
    exit;
}

$project_id = (int)$_GET['id'];

try {
    // Récupérer les détails du projet avec les informations du client
    $sql = "SELECT p.*, c.name as client_name, c.email as client_email, c.phone as client_phone 
            FROM projets p 
            LEFT JOIN clients c ON p.client_id = c.id 
            WHERE p.id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $project_id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$project) {
        $_SESSION['error'] = "Projet non trouvé.";
        header('Location: index.php');
        exit;
    }
    
} catch (PDOException $e) {
    error_log('Erreur lors de la récupération du projet : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors du chargement du projet.';
    header('Location: index.php');
    exit;
}

// Fonction pour formater la date
function formatDate($date) {
    if (empty($date)) return 'Non spécifié';
    return date('d/m/Y', strtotime($date));
}

// Fonction pour formater le statut
function formatStatus($status) {
    $statuses = [
        'pending' => ['En attente', 'secondary'],
        'in_progress' => ['En cours', 'primary'],
        'on_hold' => ['En pause', 'warning'],
        'completed' => ['Terminé', 'success'],
        'cancelled' => ['Annulé', 'danger']
    ];
    
    $status = $statuses[$status] ?? ['Inconnu', 'dark'];
    return "<span class='badge bg-{$status[1]}'>{$status[0]}</span>";
}

include '../../templates/header.php';
?>

<div class="container">
    <div class="mb-4">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php 
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0"><?php echo htmlspecialchars($project['name']); ?></h2>
            <div>
                <a href="modifier.php?id=<?php echo $project['id']; ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Modifier
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h4>Informations générales</h4>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%;">Client</th>
                            <td><?php echo htmlspecialchars($project['client_name'] ?? 'Non spécifié'); ?></td>
                        </tr>
                        <tr>
                            <th>Date de début</th>
                            <td><?php echo formatDate($project['start_date']); ?></td>
                        </tr>
                        <tr>
                            <th>Date de fin prévue</th>
                            <td><?php echo formatDate($project['end_date']); ?></td>
                        </tr>
                        <tr>
                            <th>Budget</th>
                            <td><?php echo number_format((float)$project['budget'], 2, ',', ' '); ?> €</td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td><?php echo formatStatus($project['status']); ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h4>Description</h4>
                    <div class="p-3 bg-light rounded">
                        <?php echo !empty($project['description']) ? nl2br(htmlspecialchars($project['description'])) : 'Aucune description fournie.'; ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <h4>Informations du client</h4>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Contact</h5>
                                    <p class="card-text">
                                        <?php if (!empty($project['client_name'])): ?>
                                            <strong>Nom :</strong> <?php echo htmlspecialchars($project['client_name']); ?><br>
                                        <?php endif; ?>
                                        <?php if (!empty($project['client_email'])): ?>
                                            <strong>Email :</strong> <a href="mailto:<?php echo htmlspecialchars($project['client_email']); ?>">
                                                <?php echo htmlspecialchars($project['client_email']); ?>
                                            </a><br>
                                        <?php endif; ?>
                                        <?php if (!empty($project['client_phone'])): ?>
                                            <strong>Téléphone :</strong> <?php echo htmlspecialchars($project['client_phone']); ?>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-muted">
            <small>
                Créé le <?php echo date('d/m/Y à H:i', strtotime($project['created_at'])); ?>
                <?php if ($project['created_at'] != $project['updated_at']): ?>
                    | Dernière mise à jour le <?php echo date('d/m/Y à H:i', strtotime($project['updated_at'])); ?>
                <?php endif; ?>
            </small>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>