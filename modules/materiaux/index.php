<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Récupérer la liste des matériaux
try {
    $sql = "SELECT m.*, c.nom as categorie_nom, f.name as fournisseur_nom 
            FROM materiaux m
            LEFT JOIN categories c ON m.categorie_id = c.id
            LEFT JOIN suppliers f ON m.fournisseur_id = f.id
            ORDER BY m.nom";
    $stmt = $pdo->query($sql);
    $materiaux = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des matériaux : ' . $e->getMessage());
    $error_message = 'Une erreur est survenue lors du chargement des matériaux.';
}

include '../../templates/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des matériaux</h1>
        <a href="ajouter.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un matériau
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
            <?php if (empty($materiaux)): ?>
                <div class="alert alert-info">
                    Aucun matériau n'a été trouvé.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Référence</th>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Catégorie</th>
                                <th>Fournisseur</th>
                                <th>Prix unitaire</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($materiaux as $materiel): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($materiel['id']); ?></td>
                                    <td><?php echo htmlspecialchars($materiel['reference']); ?></td>
                                    <td><?php echo htmlspecialchars($materiel['nom']); ?></td>
                                    <td><?php echo !empty($materiel['description']) ? htmlspecialchars(substr($materiel['description'], 0, 50)) . '...' : '-'; ?></td>
                                    <td><?php echo !empty($materiel['categorie_nom']) ? htmlspecialchars($materiel['categorie_nom']) : '-'; ?></td>
                                    <td><?php echo !empty($materiel['fournisseur_nom']) ? htmlspecialchars($materiel['fournisseur_nom']) : '-'; ?></td>
                                    <td><?php echo number_format($materiel['prix_unitaire'], 2, ',', ' '); ?> €</td>
                                    <td>
                                        <span class="badge bg-<?php echo $materiel['quantite_stock'] > 0 ? 'success' : 'danger'; ?>">
                                            <?php echo (int)$materiel['quantite_stock']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="voir.php?id=<?php echo $materiel['id']; ?>" class="btn btn-sm btn-info" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="modifier.php?id=<?php echo $materiel['id']; ?>" class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="supprimer.php?id=<?php echo $materiel['id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               title="Supprimer"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce matériau ? Cette action est irréversible.');">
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