<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

$errors = [];
$success = '';
$fournisseurs = [];
$materiaux = [];

// Récupérer la liste des fournisseurs
try {
    $stmt = $pdo->query("SELECT id, name as nom FROM suppliers ORDER BY name");
    $fournisseurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("ERREUR RÉCUPÉRATION FOURNISSEURS: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue lors de la récupération des fournisseurs: " . $e->getMessage();
}

// Récupérer la liste des matériaux
try {
    $stmt = $pdo->query("
        SELECT 
            m.id, 
            CONCAT(m.nom, ' (Stock: ', COALESCE(m.quantite_stock, 0), ' ', COALESCE(m.unite_mesure, 'unité'), ')') as nom, 
            COALESCE(m.quantite_stock, 0) as quantite_stock 
        FROM materiaux m 
        ORDER BY m.nom
    ");
    $materiaux = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("ERREUR RÉCUPÉRATION MATÉRIAUX: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue lors de la récupération des matériaux: " . $e->getMessage();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données
    $fournisseur_id = isset($_POST['fournisseur_id']) ? (int)$_POST['fournisseur_id'] : 0;
    $materiel_id = isset($_POST['materiel_id']) ? (int)$_POST['materiel_id'] : 0;
    $quantite = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 0;
    $prix_unitaire = isset($_POST['prix_unitaire']) ? (float)str_replace(',', '.', $_POST['prix_unitaire']) : 0;
    $date_approvisionnement = isset($_POST['date_approvisionnement']) ? $_POST['date_approvisionnement'] : date('Y-m-d');
    $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';

    // Validation
    if ($fournisseur_id <= 0) {
        $errors[] = "Veuillez sélectionner un fournisseur.";
    }
    if ($materiel_id <= 0) {
        $errors[] = "Veuillez sélectionner un matériau.";
    }
    if ($quantite <= 0) {
        $errors[] = "La quantité doit être supérieure à zéro.";
    }
    if ($prix_unitaire <= 0) {
        $errors[] = "Le prix unitaire doit être supérieur à zéro.";
    }
    if (!strtotime($date_approvisionnement)) {
        $errors[] = "La date d'approvisionnement n'est pas valide.";
    }

    if (empty($errors)) {
        try {
            // Commencer une transaction
            $pdo->beginTransaction();

            // Insérer l'approvisionnement
            $stmt = $pdo->prepare("
                INSERT INTO approvisionnements 
                (fournisseur_id, materiel_id, quantite, prix_unitaire, date_approvisionnement, notes, created_by, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $fournisseur_id,
                $materiel_id,
                $quantite,
                $prix_unitaire,
                $date_approvisionnement,
                $notes,
                $_SESSION['user_id']
            ]);

            // Mettre à jour le stock du matériau
            $stmt = $pdo->prepare("
                UPDATE materiaux 
                SET quantite_stock = quantite_stock + ?,
                    prix_unitaire = ?,
                    updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$quantite, $prix_unitaire, $materiel_id]);

            // Valider la transaction
            $pdo->commit();

            $_SESSION['success'] = "L'approvisionnement a été enregistré avec succès.";
            header('Location: /btp/modules/approvisionnements/');
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("ERREUR AJOUT APPROVISIONNEMENT: " . $e->getMessage());
            $errors[] = "Une erreur est survenue lors de l'enregistrement de l'approvisionnement: " . $e->getMessage();
        }
    }
}

// Inclure l'en-tête
include '../../templates/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Nouvel approvisionnement</h2>
        <a href="/btp/modules/approvisionnements/" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <h5 class="alert-heading">Erreurs :</h5>
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="post" action="/btp/modules/approvisionnements/ajouter.php">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="fournisseur_id" class="form-label">Fournisseur <span class="text-danger">*</span></label>
                        <select class="form-select" id="fournisseur_id" name="fournisseur_id" required>
                            <option value="">Sélectionner un fournisseur</option>
                            <?php foreach ($fournisseurs as $fournisseur): ?>
                                <option value="<?= $fournisseur['id'] ?>" <?= (isset($fournisseur_id) && $fournisseur_id == $fournisseur['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($fournisseur['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="date_approvisionnement" class="form-label">Date d'approvisionnement <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date_approvisionnement" name="date_approvisionnement" 
                               value="<?= isset($date_approvisionnement) ? htmlspecialchars($date_approvisionnement) : date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="materiel_id" class="form-label">Matériau <span class="text-danger">*</span></label>
                        <select class="form-select" id="materiel_id" name="materiel_id" required>
                            <option value="">Sélectionner un matériau</option>
                            <?php foreach ($materiaux as $materiel): ?>
                                <option value="<?= $materiel['id'] ?>" data-stock="<?= $materiel['quantite_stock'] ?>"
                                    <?= (isset($materiel_id) && $materiel_id == $materiel['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($materiel['nom']) ?> (Stock: <?= $materiel['quantite_stock'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="quantite" class="form-label">Quantité <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quantite" name="quantite" 
                               value="<?= isset($quantite) ? htmlspecialchars($quantite) : '' ?>" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <label for="prix_unitaire" class="form-label">Prix unitaire (€) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="prix_unitaire" name="prix_unitaire" 
                                   value="<?= isset($prix_unitaire) ? number_format($prix_unitaire, 2, ',', ' ') : '' ?>" required>
                            <span class="input-group-text">€</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3"><?= isset($notes) ? htmlspecialchars($notes) : '' ?></textarea>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-secondary me-md-2">Réinitialiser</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer l'approvisionnement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mise en forme du prix unitaire
    const prixUnitaireInput = document.getElementById('prix_unitaire');
    if (prixAchatInput) {
        prixAchatInput.addEventListener('blur', function() {
            let value = this.value.replace(/\s+/g, '').replace(',', '.');
            if (value && !isNaN(value)) {
                this.value = parseFloat(value).toFixed(2).replace('.', ',');
            }
        });
    }
});
</script>

<?php
// Inclure le pied de page
include '../../templates/footer.php';
?>
