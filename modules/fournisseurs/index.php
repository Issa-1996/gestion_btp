<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Récupérer la liste des fournisseurs
try {
    $sql = "SELECT * FROM suppliers ORDER BY name";
    $stmt = $pdo->query($sql);
    $fournisseurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des fournisseurs : ' . $e->getMessage());
    $error_message = 'Une erreur est survenue lors du chargement des fournisseurs.';
}

include '../../templates/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des fournisseurs</h1>
        <a href="ajouter.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un fournisseur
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

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php 
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <?php if (empty($fournisseurs)): ?>
                <div class="alert alert-info">
                    Aucun fournisseur n'a été trouvé.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Ville</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fournisseurs as $fournisseur): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($fournisseur['id']); ?></td>
                                    <td><?php echo htmlspecialchars($fournisseur['name']); ?></td>
                                    <td><?php echo !empty($fournisseur['contact_person']) ? htmlspecialchars($fournisseur['contact_person']) : '-'; ?></td>
                                    <td><?php echo !empty($fournisseur['email']) ? htmlspecialchars($fournisseur['email']) : '-'; ?></td>
                                    <td><?php echo !empty($fournisseur['phone']) ? htmlspecialchars($fournisseur['phone']) : '-'; ?></td>
                                    <td><?php echo !empty($fournisseur['city']) ? htmlspecialchars($fournisseur['city']) : '-'; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $fournisseur['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo $fournisseur['status'] === 'active' ? 'Actif' : 'Inactif'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="modifier.php?id=<?php echo $fournisseur['id']; ?>" class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="supprimer.php?id=<?php echo $fournisseur['id']; ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce fournisseur ?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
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
