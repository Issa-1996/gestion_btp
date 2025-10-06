<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

$errors = [];
$fournisseurs = [];
$materiaux = [];
$approvisionnement = null;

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

// Vérifier si l'ID de l'approvisionnement est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Identifiant d'approvisionnement invalide.";
    header('Location: /btp/modules/approvisionnements/');
    exit;
}

$approvisionnementId = (int)$_GET['id'];

// Récupérer les informations de l'approvisionnement
try {
    $stmt = $pdo->prepare("
        SELECT a.*, m.nom as materiel_nom, f.name as fournisseur_nom 
        FROM approvisionnements a
        LEFT JOIN materiaux m ON a.materiel_id = m.id
        LEFT JOIN suppliers f ON a.fournisseur_id = f.id
        WHERE a.id = ?
    ");
    $stmt->execute([$approvisionnementId]);
    
    if ($stmt->rowCount() === 0) {
        $_SESSION['error'] = "Approvisionnement introuvable.";
        header('Location: /btp/modules/approvisionnements/');
        exit;
    }
    
    $approvisionnement = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("ERREUR RÉCUPÉRATION APPROVISIONNEMENT: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue lors de la récupération de l'approvisionnement.";
    header('Location: /btp/modules/approvisionnements/');
    exit;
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
    $ancienne_quantite = $approvisionnement['quantite'];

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

            // Calculer la différence de quantité pour la mise à jour du stock
            $difference_quantite = $quantite - $ancienne_quantite;

            // Mettre à jour le stock du matériau
            $stmt = $pdo->prepare("
                UPDATE materiaux 
                SET quantite_stock = quantite_stock + ?,
                    prix_unitaire = ?,
                    updated_at = NOW()
                WHERE id = ?
                AND (quantite_stock + ?) >= 0  -- Vérifier que le stock ne deviendra pas négatif
            ");
            $stmt->execute([
                $difference_quantite,
                $prix_unitaire,
                $materiel_id,
                $difference_quantite
            ]);

            if ($stmt->rowCount() === 0) {
                throw new Exception("Erreur lors de la mise à jour du stock. Stock insuffisant.");
            }

            // Mettre à jour l'approvisionnement
            $stmt = $pdo->prepare("
                UPDATE approvisionnements 
                SET fournisseur_id = ?,
                    materiel_id = ?,
                    quantite = ?,
                    prix_unitaire = ?,
                    date_approvisionnement = ?,
                    notes = ?,
                    updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([
                $fournisseur_id,
                $materiel_id,
                $quantite,
                $prix_unitaire,
                $date_approvisionnement,
                $notes,
                $approvisionnementId
            ]);

            // Valider la transaction
            $pdo->commit();

            $_SESSION['success'] = "L'approvisionnement a été mis à jour avec succès.";
            header('Location: /btp/modules/approvisionnements/');
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("ERREUR MISE À JOUR APPROVISIONNEMENT: " . $e->getMessage());
            $errors[] = "Une erreur est survenue lors de la mise à jour de l'approvisionnement: " . $e->getMessage();
        }
    }
} else {
    // Si ce n'est pas une soumission de formulaire, utiliser les valeurs existantes
    $fournisseur_id = $approvisionnement['fournisseur_id'];
    $materiel_id = $approvisionnement['materiel_id'];
    $quantite = $approvisionnement['quantite'];
    $prix_unitaire = $approvisionnement['prix_unitaire'];
    $date_approvisionnement = $approvisionnement['date_approvisionnement'];
    $notes = $approvisionnement['notes'];
}

// Inclure l'en-tête
include '../../templates/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Modifier l'approvisionnement</h2>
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
            <form method="post" action="/btp/modules/approvisionnements/modifier.php?id=<?= $approvisionnementId ?>">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="fournisseur_id" class="form-label">Fournisseur <span class="text-danger">*</span></label>
                        <select class="form-select" id="fournisseur_id" name="fournisseur_id" required>
                            <option value="">Sélectionner un fournisseur</option>
                            <?php foreach ($fournisseurs as $fournisseur): ?>
                                <option value="<?= $fournisseur['id'] ?>" <?= ($fournisseur_id == $fournisseur['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($fournisseur['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="date_approvisionnement" class="form-label">Date d'approvisionnement <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date_approvisionnement" name="date_approvisionnement" 
                               value="<?= htmlspecialchars($date_approvisionnement) ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="materiel_id" class="form-label">Matériau <span class="text-danger">*</span></label>
                        <select class="form-select" id="materiel_id" name="materiel_id" required>
                            <option value="">Sélectionner un matériau</option>
                            <?php foreach ($materiaux as $materiel): 
                                $quantite_stock = $materiel['quantite_stock'];
                                // Si c'est le matériau actuel, on ajoute l'ancienne quantité au stock actuel
                                if ($materiel['id'] == $materiel_id) {
                                    $quantite_stock += $approvisionnement['quantite'];
                                }
                            ?>
                                <option value="<?= $materiel['id'] ?>" data-stock="<?= $quantite_stock ?>"
                                    <?= ($materiel_id == $materiel['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($materiel['nom']) ?> (Stock: <?= $quantite_stock ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="quantite" class="form-label">Quantité <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quantite" name="quantite" 
                               value="<?= htmlspecialchars($quantite) ?>" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <label for="prix_unitaire" class="form-label">Prix unitaire (€) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="prix_unitaire" name="prix_unitaire" 
                                   value="<?= number_format($prix_unitaire, 2, ',', ' ') ?>" required>
                            <span class="input-group-text">€</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3"><?= htmlspecialchars($notes) ?></textarea>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="/btp/modules/approvisionnements/" class="btn btn-secondary me-md-2">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer les modifications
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
    if (prixUnitaireInput) {
        prixUnitaireInput.addEventListener('blur', function() {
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
