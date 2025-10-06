<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

// Initialiser les variables du formulaire
$date_depense = date('Y-m-d');
$montant = '';
$description = '';
$categorie_id = '';
$projet_id = '';
$fournisseur_id = '';

// Récupérer les listes pour les menus déroulants
try {
    // Récupérer les catégories
    $categories_query = "SELECT id, nom FROM categories ORDER BY nom";
    error_log("Requête catégories: " . $categories_query);
    $stmt = $pdo->query($categories_query);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("Catégories récupérées: " . print_r($categories, true));
    
    // Récupérer les projets actifs
    $projets_query = "SELECT id, nom FROM projets WHERE statut = 'en_cours' ORDER BY nom";
    error_log("Requête projets: " . $projets_query);
    $stmt = $pdo->query($projets_query);
    $projets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("Projets récupérés: " . print_r($projets, true));
    
    // Récupérer les fournisseurs
    $fournisseurs_query = "SELECT id, name FROM supplies ORDER BY name";
    error_log("Requête fournisseurs: " . $fournisseurs_query);
    $stmt = $pdo->query($fournisseurs_query);
    $fournisseurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("Fournisseurs récupérés: " . print_r($fournisseurs, true));
    
} catch (PDOException $e) {
    error_log("ERREUR RÉCUPÉRATION DONNÉES: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue lors du chargement des données.";
    // Afficher l'erreur directement pour le débogage
    echo "<div class='alert alert-danger'>Erreur SQL: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données
    $date_depense = $_POST['date_depense'] ?? '';
    $montant = str_replace(',', '.', $_POST['montant'] ?? '0');
    $description = trim($_POST['description'] ?? '');
    $categorie_id = !empty($_POST['categorie_id']) ? (int)$_POST['categorie_id'] : null;
    $projet_id = !empty($_POST['projet_id']) ? (int)$_POST['projet_id'] : null;
    $fournisseur_id = !empty($_POST['fournisseur_id']) ? (int)$_POST['fournisseur_id'] : null;
    
    // Validation
    $errors = [];
    
    if (empty($date_depense)) {
        $errors[] = "La date est obligatoire.";
    }
    
    if (!is_numeric($montant) || $montant <= 0) {
        $errors[] = "Le montant doit être un nombre positif.";
    }
    
    if (empty($description)) {
        $errors[] = "La description est obligatoire.";
    }
    
    // Si pas d'erreurs, procéder à l'insertion
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Log des données avant insertion
            error_log("Données à insérer: " . print_r([
                'date_depense' => $date_depense,
                'montant' => $montant,
                'description' => $description,
                'categorie_id' => $categorie_id,
                'projet_id' => $projet_id,
                'fournisseur_id' => $fournisseur_id
            ], true));
            
            // Insérer la dépense
            $sql = "
                INSERT INTO depenses (
                    date_depense, montant, description, 
                    categorie_id, projet_id, fournisseur_id, 
                    created_at, updated_at
                ) VALUES (
                    :date_depense, :montant, :description, 
                    :categorie_id, :projet_id, :fournisseur_id, 
                    NOW(), NOW()
                )";
            
            error_log("Requête SQL: " . $sql);
            
            $stmt = $pdo->prepare($sql);
            
            $params = [
                'date_depense' => $date_depense,
                'montant' => $montant,
                'description' => $description,
                'categorie_id' => $categorie_id,
                'projet_id' => $projet_id,
                'fournisseur_id' => $fournisseur_id
            ];
            
            error_log("Paramètres: " . print_r($params, true));
            
            $stmt->execute($params);
            
            $pdo->commit();
            
            $_SESSION['success'] = "La dépense a été enregistrée avec succès.";
            header('Location: /btp/modules/depenses/');
            exit;
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("ERREUR AJOUT DÉPENSE: " . $e->getMessage());
            $_SESSION['error'] = "Une erreur est survenue lors de l'enregistrement de la dépense.";
        }
    } else {
        $_SESSION['error'] = implode("<br>", $errors);
    }
}

// Inclure l'en-tête
include '../../templates/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Nouvelle Dépense</h2>
        <a href="/btp/modules/depenses/" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="post" action="/btp/modules/depenses/ajouter.php">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="date_depense" class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date_depense" name="date_depense" 
                               value="<?= htmlspecialchars($date_depense) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="montant" class="form-label">Montant (€) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="montant" name="montant" 
                                   value="<?= htmlspecialchars($montant) ?>" required>
                            <span class="input-group-text">€</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="categorie_id" class="form-label">Catégorie</label>
                        <select class="form-select" id="categorie_id" name="categorie_id">
                            <option value="">Sélectionner une catégorie</option>
                            <?php foreach ($categories as $categorie): ?>
                                <option value="<?= $categorie['id'] ?>" <?= ($categorie_id == $categorie['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($categorie['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="projet_id" class="form-label">Projet</label>
                        <select class="form-select" id="projet_id" name="projet_id">
                            <option value="">Sélectionner un projet (optionnel)</option>
                            <?php foreach ($projets as $projet): ?>
                                <option value="<?= $projet['id'] ?>" <?= ($projet_id == $projet['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($projet['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="fournisseur_id" class="form-label">Fournisseur</label>
                        <select class="form-select" id="fournisseur_id" name="fournisseur_id">
                            <option value="">Sélectionner un fournisseur (optionnel)</option>
                            <?php foreach ($fournisseurs as $fournisseur): ?>
                                <option value="<?= $fournisseur['id'] ?>" <?= ($fournisseur_id == $fournisseur['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($fournisseur['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="description" name="description" rows="3" required><?= htmlspecialchars($description) ?></textarea>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="/btp/modules/depenses/" class="btn btn-secondary me-md-2">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mise en forme du montant
    const montantInput = document.getElementById('montant');
    if (montantInput) {
        montantInput.addEventListener('blur', function() {
            let value = this.value.replace(/\s+/g, '').replace(',', '.');
            if (value && !isNaN(value)) {
                this.value = parseFloat(value).toFixed(2);
            }
        });
    }
});
</script>

<?php
// Inclure le pied de page
include '../../templates/footer.php';
?>
