<?php
require_once __DIR__ . '/../../config/init.php';
require_once __DIR__ . '/../../includes/header.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

$errors = [];
$client = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'address' => '',
    'city' => '',
    'postal_code' => '',
    'company' => '',
    'tax_number' => '',
    'notes' => '',
    'created_by' => null
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données
    $client['name'] = trim($_POST['name'] ?? '');
    $client['email'] = trim($_POST['email'] ?? '');
    $client['phone'] = trim($_POST['phone'] ?? '');
    $client['address'] = trim($_POST['address'] ?? '');
    $client['city'] = trim($_POST['city'] ?? '');
    $client['postal_code'] = trim($_POST['postal_code'] ?? '');
    $client['company'] = trim($_POST['company'] ?? '');
    $client['tax_number'] = trim($_POST['tax_number'] ?? '');
    $client['notes'] = trim($_POST['notes'] ?? '');
    // Si aucun utilisateur n'est connecté, on utilise 1 (admin par défaut)
    $client['created_by'] = $_SESSION['user_id'] ?? 1;

    // Validation
    if (empty($client['name'])) {
        $errors[] = "Le nom du client est obligatoire.";
    }

    if (!empty($client['email']) && !filter_var($client['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $query = "INSERT INTO clients (name, email, phone, address, city, postal_code, company, tax_number, notes, created_by, created_at, status) 
                     VALUES (:name, :email, :phone, :address, :city, :postal_code, :company, :tax_number, :notes, :created_by, NOW(), 'active')";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ':name' => $client['name'],
                ':email' => $client['email'] ?: null,
                ':phone' => $client['phone'] ?: null,
                ':address' => $client['address'] ?: null,
                ':city' => $client['city'] ?: null,
                ':postal_code' => $client['postal_code'] ?: null,
                ':company' => $client['company'] ?: null,
                ':tax_number' => $client['tax_number'] ?: null,
                ':notes' => $client['notes'] ?: null,
                ':created_by' => $client['created_by']
            ]);

            $pdo->commit();
            
            $_SESSION['success'] = "Le client a été ajouté avec succès.";
            header('Location: /btp/modules/clients/');
            exit;
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = "Une erreur est survenue lors de l'ajout du client : " . $e->getMessage();
        }
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="h4 mb-0">Ajouter un nouveau client</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="/btp/modules/clients/ajouter.php">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nom du client <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= htmlspecialchars($client['name']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="company" class="form-label">Entreprise</label>
                                <input type="text" class="form-control" id="company" name="company" 
                                       value="<?= htmlspecialchars($client['company']) ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($client['email']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($client['phone']) ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Adresse</label>
                            <input type="text" class="form-control" id="address" name="address" 
                                   value="<?= htmlspecialchars($client['address']) ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="postal_code" class="form-label">Code postal</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" 
                                       value="<?= htmlspecialchars($client['postal_code']) ?>">
                            </div>
                            <div class="col-md-8 mb-3">
                                <label for="city" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="city" name="city" 
                                       value="<?= htmlspecialchars($client['city']) ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tax_number" class="form-label">N° de TVA</label>
                                <input type="text" class="form-control" id="tax_number" name="tax_number" 
                                       value="<?= htmlspecialchars($client['tax_number']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">Pays</label>
                                <select class="form-select" id="country" name="country">
                                    <option value="France" selected>France</option>
                                    <option value="Belgique">Belgique</option>
                                    <option value="Suisse">Suisse</option>
                                    <option value="Luxembourg">Luxembourg</option>
                                    <option value="Autre">Autre</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"><?= htmlspecialchars($client['notes']) ?></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/btp/modules/clients/" class="btn btn-secondary me-md-2">Annuler</a>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
