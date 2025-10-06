<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Récupérer les catégories et fournisseurs pour les listes déroulantes
try {
    $categories = $pdo->query("SELECT id, nom FROM categories ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    $fournisseurs = $pdo->query("SELECT id, name as nom FROM suppliers ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des données : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors du chargement des données.';
    header('Location: index.php');
    exit;
}

$errors = [];
$materiel = [
    'reference' => '',
    'nom' => '',
    'description' => '',
    'categorie_id' => '',
    'fournisseur_id' => '',
    'prix_unitaire' => '0.00',
    'quantite_stock' => '0',
    'unite_mesure' => 'unité',
    'seuil_alerte' => '5'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation et nettoyage des données
    $materiel['reference'] = trim($_POST['reference'] ?? '');
    $materiel['nom'] = trim($_POST['nom'] ?? '');
    $materiel['description'] = trim($_POST['description'] ?? '');
    $materiel['categorie_id'] = !empty($_POST['categorie_id']) ? (int)$_POST['categorie_id'] : null;
    $materiel['fournisseur_id'] = !empty($_POST['fournisseur_id']) ? (int)$_POST['fournisseur_id'] : null;
    $materiel['prix_unitaire'] = str_replace(',', '.', $_POST['prix_unitaire'] ?? '0');
    $materiel['quantite_stock'] = (int)($_POST['quantite_stock'] ?? 0);
    $materiel['unite_mesure'] = trim($_POST['unite_mesure'] ?? 'unité');
    $materiel['seuil_alerte'] = (int)($_POST['seuil_alerte'] ?? 5);

    // Validation
    if (empty($materiel['reference'])) {
        $errors[] = "La référence est obligatoire.";
    }
    if (empty($materiel['nom'])) {
        $errors[] = "Le nom est obligatoire.";
    }
    if (!is_numeric($materiel['prix_unitaire']) || $materiel['prix_unitaire'] < 0) {
        $errors[] = "Le prix unitaire doit être un nombre positif.";
    }
    if ($materiel['quantite_stock'] < 0) {
        $errors[] = "La quantité en stock ne peut pas être négative.";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $sql = "INSERT INTO materiaux (
                        reference, nom, description, categorie_id, fournisseur_id, 
                        prix_unitaire, quantite_stock, unite_mesure, seuil_alerte
                    ) VALUES (
                        :reference, :nom, :description, :categorie_id, :fournisseur_id, 
                        :prix_unitaire, :quantite_stock, :unite_mesure, :seuil_alerte
                    )";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':reference' => $materiel['reference'],
                ':nom' => $materiel['nom'],
                ':description' => $materiel['description'],
                ':categorie_id' => $materiel['categorie_id'],
                ':fournisseur_id' => $materiel['fournisseur_id'],
                ':prix_unitaire' => $materiel['prix_unitaire'],
                ':quantite_stock' => $materiel['quantite_stock'],
                ':unite_mesure' => $materiel['unite_mesure'],
                ':seuil_alerte' => $materiel['seuil_alerte']
            ]);

            $pdo->commit();
            
            $_SESSION['success'] = "Le matériau a été ajouté avec succès.";
            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            // Log détaillé de l'erreur
            error_log('Erreur PDO: ' . $e->getMessage());
            error_log('Code erreur: ' . $e->getCode());
            error_log('Info erreur: ' . print_r($pdo->errorInfo(), true));
            
            if ($e->getCode() == '23000') {
                $errors[] = "Une erreur est survenue. La référence ou le nom existe peut-être déjà.";
            } else {
                $errors[] = "Erreur détaillée: " . $e->getMessage();
            }
        }
    }
}

include '../../templates/header.php';
?>

<div class="container">
    <div class="mb-4">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <h1>Ajouter un matériau</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="post" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="reference" class="form-label">Référence <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="reference" name="reference" required
                                   value="<?php echo htmlspecialchars($materiel['reference']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" required
                                   value="<?php echo htmlspecialchars($materiel['nom']); ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php 
                        echo htmlspecialchars($materiel['description']); 
                    ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="categorie_id" class="form-label">Catégorie</label>
                            <select class="form-select" id="categorie_id" name="categorie_id">
                                <option value="">Sélectionnez une catégorie</option>
                                <?php foreach ($categories as $categorie): ?>
                                    <option value="<?php echo $categorie['id']; ?>"
                                        <?php echo ($materiel['categorie_id'] == $categorie['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($categorie['nom']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="fournisseur_id" class="form-label">Fournisseur</label>
                            <select class="form-select" id="fournisseur_id" name="fournisseur_id">
                                <option value="">Sélectionnez un fournisseur</option>
                                <?php foreach ($fournisseurs as $fournisseur): ?>
                                    <option value="<?php echo $fournisseur['id']; ?>"
                                        <?php echo ($materiel['fournisseur_id'] == $fournisseur['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($fournisseur['nom']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="prix_unitaire" class="form-label">Prix unitaire (€) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" class="form-control" id="prix_unitaire" 
                                       name="prix_unitaire" required
                                       value="<?php echo htmlspecialchars($materiel['prix_unitaire']); ?>">
                                <span class="input-group-text">€</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="quantite_stock" class="form-label">Quantité en stock</label>
                            <input type="number" min="0" class="form-control" id="quantite_stock" 
                                   name="quantite_stock"
                                   value="<?php echo htmlspecialchars($materiel['quantite_stock']); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="unite_mesure" class="form-label">Unité de mesure</label>
                            <select class="form-select" id="unite_mesure" name="unite_mesure">
                                <option value="unité" <?php echo $materiel['unite_mesure'] == 'unité' ? 'selected' : ''; ?>>Unité</option>
                                <option value="mètre" <?php echo $materiel['unite_mesure'] == 'mètre' ? 'selected' : ''; ?>>Mètre</option>
                                <option value="m²" <?php echo $materiel['unite_mesure'] == 'm²' ? 'selected' : ''; ?>>Mètre carré (m²)</option>
                                <option value="m³" <?php echo $materiel['unite_mesure'] == 'm³' ? 'selected' : ''; ?>>Mètre cube (m³)</option>
                                <option value="kg" <?php echo $materiel['unite_mesure'] == 'kg' ? 'selected' : ''; ?>>Kilogramme (kg)</option>
                                <option value="litre" <?php echo $materiel['unite_mesure'] == 'litre' ? 'selected' : ''; ?>>Litre</option>
                                <option value="paquet" <?php echo $materiel['unite_mesure'] == 'paquet' ? 'selected' : ''; ?>>Paquet</option>
                                <option value="carton" <?php echo $materiel['unite_mesure'] == 'carton' ? 'selected' : ''; ?>>Carton</option>
                                <option value="rouleau" <?php echo $materiel['unite_mesure'] == 'rouleau' ? 'selected' : ''; ?>>Rouleau</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="seuil_alerte" class="form-label">Seuil d'alerte</label>
                            <input type="number" min="0" class="form-control" id="seuil_alerte" 
                                   name="seuil_alerte"
                                   value="<?php echo htmlspecialchars($materiel['seuil_alerte']); ?>">
                            <div class="form-text">Alerte quand le stock est inférieur à cette valeur</div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>