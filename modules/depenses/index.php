<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

// Récupérer la liste des dépenses avec les informations associées
try {
    $query = "
        SELECT d.*, c.nom as categorie_nom, 
               p.nom as projet_nom, f.name as fournisseur_nom
        FROM depenses d
        LEFT JOIN categories c ON d.categorie_id = c.id
        LEFT JOIN projets p ON d.projet_id = p.id
        LEFT JOIN supplies f ON d.fournisseur_id = f.id
        ORDER BY d.date_depense DESC
    ";
    
    $stmt = $pdo->query($query);
    $depenses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("ERREUR RÉCUPÉRATION DÉPENSES: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue lors de la récupération des dépenses.";
}

// Inclure l'en-tête
include '../../templates/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des Dépenses</h2>
        <a href="/btp/modules/depenses/ajouter.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvelle Dépense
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
            <?php if (!empty($depenses)): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Catégorie</th>
                                <th>Projet</th>
                                <th>Fournisseur</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($depenses as $depense): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($depense['date_depense'])) ?></td>
                                    <td><?= number_format($depense['montant'], 2, ',', ' ') ?> €</td>
                                    <td><?= htmlspecialchars($depense['categorie_nom'] ?? 'Non spécifiée') ?></td>
                                    <td><?= htmlspecialchars($depense['projet_nom'] ?? 'Général') ?></td>
                                    <td><?= htmlspecialchars($depense['fournisseur_nom'] ?? 'Non spécifié') ?></td>
                                    <td><?= htmlspecialchars($depense['description']) ?></td>
                                    <td>
                                        <a href="/btp/modules/depenses/modifier.php?id=<?= $depense['id'] ?>" 
                                           class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="/btp/modules/depenses/supprimer.php?id=<?= $depense['id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette dépense ?')"
                                           title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">Aucune dépense enregistrée pour le moment.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// Inclure le pied de page
include '../../templates/footer.php';
?>
