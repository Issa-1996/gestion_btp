<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'ID du fournisseur est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'ID du fournisseur invalide.';
    header('Location: index.php');
    exit;
}

$supplier_id = (int)$_GET['id'];
$errors = [];

// Récupérer les informations du fournisseur
$supplier = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id = ?");
    $stmt->execute([$supplier_id]);
    $supplier = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$supplier) {
        $_SESSION['error'] = 'Fournisseur non trouvé.';
        header('Location: index.php');
        exit;
    }
    
    // Initialiser les données du formulaire avec les valeurs du fournisseur
    $formData = [
        'name' => $supplier['name'],
        'contact_person' => $supplier['contact_person'],
        'email' => $supplier['email'],
        'phone' => $supplier['phone'],
        'address' => $supplier['address'],
        'city' => $supplier['city'],
        'postal_code' => $supplier['postal_code'],
        'country' => $supplier['country'],
        'tax_number' => $supplier['tax_number'],
        'status' => $supplier['status']
    ];
    
} catch (PDOException $e) {
    error_log('Erreur lors de la récupération du fournisseur : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors de la récupération des informations du fournisseur.';
    header('Location: index.php');
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $formData = [
        'name' => trim($_POST['name'] ?? ''),
        'contact_person' => trim($_POST['contact_person'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'postal_code' => trim($_POST['postal_code'] ?? ''),
        'country' => trim($_POST['country'] ?? 'France'),
        'tax_number' => trim($_POST['tax_number'] ?? ''),
        'status' => trim($_POST['status'] ?? 'active'),
        'id' => $supplier_id
    ];
    
    // Validation des données
    if (empty($formData['name'])) {
        $errors[] = 'Le nom du fournisseur est obligatoire.';
    }
    
    if (!empty($formData['email']) && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'L\'adresse email n\'est pas valide.';
    }
    
    if (empty($errors)) {
        try {
            // Vérifier si un autre fournisseur avec le même nom existe déjà
            $stmt = $pdo->prepare("SELECT id FROM suppliers WHERE name = ? AND id != ?");
            $stmt->execute([$formData['name'], $supplier_id]);
            
            if ($stmt->fetch()) {
                $errors[] = 'Un autre fournisseur avec ce nom existe déjà.';
            } else {
                // Mettre à jour le fournisseur
                $sql = "
                    UPDATE suppliers SET
                        name = :name,
                        contact_person = :contact_person,
                        email = :email,
                        phone = :phone,
                        address = :address,
                        city = :city,
                        postal_code = :postal_code,
                        country = :country,
                        tax_number = :tax_number,
                        status = :status,
                        updated_at = NOW()
                    WHERE id = :id
                ";
                
                $stmt = $pdo->prepare($sql);
                
                if ($stmt->execute($formData)) {
                    $_SESSION['success'] = 'Le fournisseur a été mis à jour avec succès.';
                    header('Location: index.php');
                    exit;
                } else {
                    $errors[] = 'Une erreur est survenue lors de la mise à jour du fournisseur.';
                }
            }
        } catch (PDOException $e) {
            error_log('Erreur lors de la mise à jour du fournisseur : ' . $e->getMessage());
            $errors[] = 'Une erreur est survenue lors de la mise à jour du fournisseur.';
        }
    }
}

include '../../templates/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Modifier le fournisseur</h1>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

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
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom du fournisseur <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required 
                                   value="<?php echo htmlspecialchars($formData['name']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="contact_person" class="form-label">Personne à contacter</label>
                            <input type="text" class="form-control" id="contact_person" name="contact_person"
                                   value="<?php echo htmlspecialchars($formData['contact_person']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?php echo htmlspecialchars($formData['email']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                   value="<?php echo htmlspecialchars($formData['phone']); ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="address" class="form-label">Adresse</label>
                            <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="postal_code" class="form-label">Code postal</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code"
                                           value="<?php echo htmlspecialchars($formData['postal_code']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="city" class="form-label">Ville</label>
                                    <input type="text" class="form-control" id="city" name="city"
                                           value="<?php echo htmlspecialchars($formData['city']); ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="country" class="form-label">Pays</label>
                            <input type="text" class="form-control" id="country" name="country"
                                   value="<?php echo htmlspecialchars($formData['country']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="tax_number" class="form-label">Numéro de TVA</label>
                            <input type="text" class="form-control" id="tax_number" name="tax_number"
                                   value="<?php echo htmlspecialchars($formData['tax_number']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" <?php echo $formData['status'] === 'active' ? 'selected' : ''; ?>>Actif</option>
                                <option value="inactive" <?php echo $formData['status'] === 'inactive' ? 'selected' : ''; ?>>Inactif</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="index.php" class="btn btn-secondary me-md-2">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>
