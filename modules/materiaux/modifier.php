<?php
require_once __DIR__ . '/../../config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID de matériau non valide.";
    header('Location: index.php');
    exit;
}

$materiel_id = (int)$_GET['id'];
$error = '';

// Récupérer les données du matériau
try {
    $stmt = $pdo->prepare("SELECT * FROM materiaux WHERE id = :id");
    $stmt->execute([':id' => $materiel_id]);
    $materiel = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$materiel) {
        $_SESSION['error'] = "Matériau non trouvé.";
        header('Location: index.php');
        exit;
    }

    // Récupérer les catégories et fournisseurs
    $stmt = $pdo->query("SELECT id, nom FROM categories ORDER BY nom");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->query("SELECT id, name as nom FROM suppliers ORDER BY name");
    $fournisseurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des données : ' . $e->getMessage());
    $error = 'Une erreur est survenue lors du chargement des données.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données
    $reference = trim($_POST['reference'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categorie_id = !empty($_POST['categorie_id']) ? (int)$_POST['categorie_id'] : null;
    $fournisseur_id = !empty($_POST['fournisseur_id']) ? (int)$_POST['fournisseur_id'] : null;
    $prix_unitaire = !empty($_POST['prix_unitaire']) ? str_replace(',', '.', $_POST['prix_unitaire']) : 0;
    $quantite_stock = (int)($_POST['quantite_stock'] ?? 0);
    $unite_mesure = trim($_POST['unite_mesure'] ?? 'unité');
    $seuil_alerte = (int)($_POST['seuil_alerte'] ?? 5);

    // Validation
    if (empty($reference) || empty($nom)) {
        $error = 'Les champs Référence et Nom sont obligatoires.';
    } elseif (!is_numeric($prix_unitaire) || $prix_unitaire < 0) {
        $error = 'Le prix unitaire doit être un nombre positif.';
    } else {
        try {
            $pdo->beginTransaction();

            $sql = "UPDATE materiaux SET 
                    reference = :reference,
                    nom = :nom,
                    description = :description,
                    categorie_id = :categorie_id,
                    fournisseur_id = :fournisseur_id,
                    prix_unitaire = :prix_unitaire,
                    quantite_stock = :quantite_stock,
                    unite_mesure = :unite_mesure,
                    seuil_alerte = :seuil_alerte,
                    updated_at = NOW()
                    WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':reference' => $reference,
                ':nom' => $nom,
                ':description' => $description,
                ':categorie_id' => $categorie_id,
                ':fournisseur_id' => $fournisseur_id,
                ':prix_unitaire' => $prix_unitaire,
                ':quantite_stock' => $quantite_stock,
                ':unite_mesure' => $unite_mesure,
                ':seuil_alerte' => $seuil_alerte,
                ':id' => $materiel_id
            ]);

            $pdo->commit();
            $_SESSION['success'] = "Le matériau a été mis à jour avec succès.";
            header("Location: voir.php?id=$materiel_id");
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            if ($e->getCode() == '23000') {
                $error = 'Cette référence est déjà utilisée. Veuillez en choisir une autre.';
            } else {
                error_log('Erreur lors de la mise à jour du matériau : ' . $e->getMessage());
                $error = 'Une erreur est survenue lors de la mise à jour du matériau.';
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

    <h1>Modifier le matériau</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="post" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="reference" class="form-label">Référence <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="reference" name="reference" required
                                   value="<?php echo htmlspecialchars($_POST['reference'] ?? $materiel['reference']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" required
                                   value="<?php echo htmlspecialchars($_POST['nom'] ?? $materiel['nom']); ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php 
                        echo htmlspecialchars($_POST['description'] ?? $materiel['description']); 
                    ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="categorie_id" class="form-label">Catégorie</label>
                            <select class="form-select" id="categorie_id" name="categorie_id">
                                <option value="">-- Sélectionner une catégorie --</option>
                                <?php foreach ($categories as $categorie): ?>
                                    <option value="<?php echo $categorie['id']; ?>" 
                                        <?php echo (isset($_POST['categorie_id']) ? $_POST['categorie_id'] : $materiel['categorie_id']) == $categorie['id'] ? 'selected' : ''; ?>>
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
                                <option value="">-- Sélectionner un fournisseur --</option>
                                <?php foreach ($fournisseurs as $fournisseur): ?>
                                    <option value="<?php echo $fournisseur['id']; ?>"
                                        <?php echo (isset($_POST['fournisseur_id']) ? $_POST['fournisseur_id'] : $materiel['fournisseur_id']) == $fournisseur['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($fournisseur['nom']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="prix_unitaire" class="form-label">Prix unitaire (€) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" class="form-control" id="prix_unitaire" 
                                       name="prix_unitaire" required
                                       value="<?php echo htmlspecialchars(number_format($_POST['prix_unitaire'] ?? $materiel['prix_unitaire'], 2, '.', '')); ?>">
                                <span class="input-group-text">€</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="quantite_stock" class="form-label">Quantité en stock</label>
                            <input type="number" min="0" class="form-control" id="quantite_stock" 
                                   name="quantite_stock" 
                                   value="<?php echo htmlspecialchars($_POST['quantite_stock'] ?? $materiel['quantite_stock']); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="unite_mesure" class="form-label">Unité</label>
                            <input type="text" class="form-control" id="unite_mesure" name="unite_mesure" 
                                   value="<?php echo htmlspecialchars($_POST['unite_mesure'] ?? $materiel['unite_mesure']); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="seuil_alerte" class="form-label">Seuil d'alerte</label>
                            <input type="number" min="0" class="form-control" id="seuil_alerte" 
                                   name="seuil_alerte" 
                                   value="<?php echo htmlspecialchars($_POST['seuil_alerte'] ?? $materiel['seuil_alerte']); ?>">
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer les modifications