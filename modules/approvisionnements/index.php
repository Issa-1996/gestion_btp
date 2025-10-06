<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

// Récupérer la liste des approvisionnements avec les informations des fournisseurs et matériaux
try {
    $query = "
        SELECT 
            a.*, 
            f.name as fournisseur_nom, 
            m.nom as materiel_nom,
            m.unite_mesure
        FROM approvisionnements a 
        LEFT JOIN suppliers f ON a.fournisseur_id = f.id 
        LEFT JOIN materiaux m ON a.materiel_id = m.id 
        ORDER BY a.date_approvisionnement DESC
    ";
    $stmt = $pdo->query($query);
    $approvisionnements = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("ERREUR LECTURE APPROVISIONNEMENTS: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue lors de la récupération des approvisionnements: " . $e->getMessage();
    $approvisionnements = [];
}

// Inclure l'en-tête
include '../../templates/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des approvisionnements</h2>
        <a href="/btp/modules/approvisionnements/ajouter.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvel approvisionnement
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <?php if (empty($approvisionnements)): ?>
                <div class="alert alert-info">Aucun approvisionnement enregistré pour le moment.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Fournisseur</th>
                                <th>Matériel</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Total</th>
                                <th>Unité</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($approvisionnements as $approvisionnement): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($approvisionnement['date_approvisionnement'])) ?></td>
                                    <td><?= htmlspecialchars($approvisionnement['fournisseur_nom']) ?></td>
                                    <td><?= htmlspecialchars($approvisionnement['materiel_nom']) ?></td>
                                    <td><?= $approvisionnement['quantite'] ?></td>
                                    <td><?= number_format($approvisionnement['prix_unitaire'], 2, ',', ' ') ?> €</td>
                                    <td><?= number_format($approvisionnement['quantite'] * $approvisionnement['prix_unitaire'], 2, ',', ' ') ?> €</td>
                                    <td><?= htmlspecialchars($approvisionnement['unite_mesure'] ?? 'unité') ?></td>
                                    <td>
                                        <a href="/btp/modules/approvisionnements/modifier.php?id=<?= $approvisionnement['id'] ?>" 
                                           class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="/btp/modules/approvisionnements/supprimer.php?id=<?= $approvisionnement['id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet approvisionnement ?')"
                                           title="Supprimer">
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

<?php
// Inclure le pied de page
include '../../templates/footer.php';
?>
