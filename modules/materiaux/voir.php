<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID de matériau non valide.";
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

// Récupérer les informations du matériau
try {
    $sql = "SELECT m.*, c.nom as categorie_nom, f.name as fournisseur_nom 
            FROM materiaux m
            LEFT JOIN categories c ON m.categorie_id = c.id
            LEFT JOIN suppliers f ON m.fournisseur_id = f.id
            WHERE m.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $materiel = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$materiel) {
        $_SESSION['error'] = "Matériau non trouvé.";
        header('Location: index.php');
        exit;
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération du matériau : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors du chargement des informations du matériau.';
    header('Location: index.php');
    exit;
}

include '../../templates/header.php';
?>

<div class="container">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
        <div>
            <a href="modifier.php?id=<?php echo $materiel['id']; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0"><?php echo htmlspecialchars($materiel['nom']); ?></h2>
            <span class="badge bg-<?php 
                echo $materiel['quantite_stock'] <= 0 ? 'danger' : 
                    ($materiel['quantite_stock'] <= $materiel['seuil_alerte'] ? 'warning' : 'success'); 
            ?>">
                Stock: <?php echo (int)$materiel['quantite_stock'] . ' ' . htmlspecialchars($materiel['unite_mesure']); ?>
            </span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%;">Référence</th>
                            <td><?php echo htmlspecialchars($materiel['reference']); ?></td>
                        </tr>
                        <tr>
                            <th>Catégorie</th>
                            <td><?php echo !empty($materiel['categorie_nom']) ? htmlspecialchars($materiel['categorie_nom']) : 'Non spécifiée'; ?></td>
                        </tr>
                        <tr>
                            <th>Fournisseur</th>
                            <td><?php echo !empty($materiel['fournisseur_nom']) ? htmlspecialchars($materiel['fournisseur_nom']) : 'Non spécifié'; ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%;">Prix unitaire</th>
                            <td><?php echo number_format($materiel['prix_unitaire'], 2, ',', ' '); ?> €</td>
                        </tr>
                        <tr>
                            <th>Stock actuel</th>
                            <td>
                                <?php echo (int)$materiel['quantite_stock']; ?> 
                                <?php echo htmlspecialchars($materiel['unite_mesure']); ?>
                                <?php if ($materiel['quantite_stock'] <= $materiel['seuil_alerte']): ?>
                                    <span class="badge bg-<?php echo $materiel['quantite_stock'] <= 0 ? 'danger' : 'warning'; ?> ms-2">
                                        <?php echo $materiel['quantite_stock'] <= 0 ? 'Rupture de stock' : 'Stock faible'; ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Seuil d'alerte</th>
                            <td><?php echo (int)$materiel['seuil_alerte']; ?> <?php echo htmlspecialchars($materiel['unite_mesure']); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <?php if (!empty($materiel['description'])): ?>
                <div class="mt-4">
                    <h5>Description</h5>
                    <div class="p-3 bg-light rounded">
                        <?php echo nl2br(htmlspecialchars($materiel['description'])); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-footer text-muted">
            <small>
                Créé le <?php echo date('d/m/Y à H:i', strtotime($materiel['created_at'])); ?>
                <?php if ($materiel['created_at'] != $materiel['updated_at']): ?>
                    | Dernière mise à jour le <?php echo date('d/m/Y à H:i', strtotime($materiel['updated_at'])); ?>
                <?php endif; ?>
            </small>
        </div>
    </div>

    <!-- Historique des mouvements de stock (à implémenter ultérieurement) -->
    <div class="card">
        <div class="card-header">
            <h3 class="h5 mb-0">Historique des mouvements</h3>
        </div>
        <div class="card-body">
            <p class="text-muted">L'historique des mouvements de stock sera disponible prochainement.</p>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>