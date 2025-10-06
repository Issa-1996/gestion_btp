<?php
require_once __DIR__ . '/../../config/init.php';
require_once __DIR__ . '/../../includes/header.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

// Vérifier si l'ID du client est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Identifiant de client invalide.";
    header('Location: /btp/modules/clients/');
    exit;
}

$clientId = (int)$_GET['id'];
$errors = [];

// Récupérer les informations du client
$query = "SELECT * FROM clients WHERE id = :id";
$stmt = $pdo->prepare($query);
$stmt->execute([':id' => $clientId]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifier si le client existe
if (!$client) {
    $_SESSION['error'] = "Client introuvable.";
    header('Location: /btp/modules/clients/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données
    $client['name'] = trim($_POST['nom'] ?? '');
    $client['email'] = trim($_POST['email'] ?? '');
    $client['phone'] = trim($_POST['telephone'] ?? '');
    $client['address'] = trim($_POST['adresse'] ?? '');
    $client['postal_code'] = trim($_POST['code_postal'] ?? '');
    $client['city'] = trim($_POST['ville'] ?? '');
    $client['company'] = trim($_POST['societe'] ?? '');

    // Validation
    if (empty($client['name'])) {
        $errors[] = "Le nom est obligatoire.";
    }

    if (!empty($client['email']) && !filter_var($client['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $query = "UPDATE clients SET 
                     name = :name, 
                     email = :email, 
                     phone = :phone, 
                     address = :address, 
                     postal_code = :postal_code, 
                     city = :city,
                     company = :company,
                     updated_at = NOW() 
                     WHERE id = :id";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ':id' => $clientId,
                ':name' => $client['name'],
                ':email' => $client['email'] ?: null,
                ':phone' => $client['phone'] ?: null,
                ':address' => $client['address'] ?: null,
                ':postal_code' => $client['postal_code'] ?: null,
                ':city' => $client['city'] ?: null,
                ':company' => $client['company'] ?: null
            ]);

            $pdo->commit();
            
            $_SESSION['success'] = "Les informations du client ont été mises à jour avec succès.";
            header('Location: /btp/modules/clients/');
            exit;
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = "Une erreur est survenue lors de la mise à jour du client : " . $e->getMessage();
        }
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="h4 mb-0">Modifier le client</h2>
                    <a href="/btp/modules/clients/" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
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

                    <form method="post" action="/btp/modules/clients/modifier.php?id=<?= $clientId ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nom" name="nom" 
                                       value="<?= htmlspecialchars($client['name'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="societe" class="form-label">Société</label>
                                <input type="text" class="form-control" id="societe" name="societe" 
                                       value="<?= htmlspecialchars($client['company'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($client['email'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" id="telephone" name="telephone" 
                                       value="<?= htmlspecialchars($client['phone'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <input type="text" class="form-control" id="adresse" name="adresse" 
                                   value="<?= htmlspecialchars($client['address'] ?? '') ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="code_postal" class="form-label">Code postal</label>
                                <input type="text" class="form-control" id="code_postal" name="code_postal" 
                                       value="<?= htmlspecialchars($client['postal_code'] ?? '') ?>">
                            </div>
                            <div class="col-md-8 mb-3">
                                <label for="ville" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="ville" name="ville" 
                                       value="<?= htmlspecialchars($client['city'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/btp/modules/clients/" class="btn btn-secondary me-md-2">Annuler</a>
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
