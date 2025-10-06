<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'utilisateur a les droits d'administration
// if ($_SESSION['role'] !== 'admin') {
//     $_SESSION['error'] = 'Accès refusé. Vous n\'avez pas les droits nécessaires.';
//     header('Location: /btp/dashboard.php');
//     exit;
// }

$errors = [];
$nom = '';
$description = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation des données
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($nom)) {
        $errors[] = 'Le nom de la catégorie est obligatoire.';
    }
    
    if (strlen($nom) > 100) {
        $errors[] = 'Le nom de la catégorie ne doit pas dépasser 100 caractères.';
    }
    
    if (empty($errors)) {
        try {
            // Vérifier si la catégorie existe déjà
            $stmt = $pdo->prepare("SELECT id FROM categories WHERE nom = ?");
            $stmt->execute([$nom]);
            
            if ($stmt->fetch()) {
                $errors[] = 'Une catégorie avec ce nom existe déjà.';
            } else {
                // Insérer la nouvelle catégorie
                $stmt = $pdo->prepare("
                    INSERT INTO categories (nom, description, created_at, updated_at) 
                    VALUES (?, ?, NOW(), NOW())
                ");
                
                if ($stmt->execute([$nom, $description ?: null])) {
                    $_SESSION['success'] = 'La catégorie a été ajoutée avec succès.';
                    header('Location: index.php');
                    exit;
                } else {
                    $errors[] = 'Une erreur est survenue lors de l\'ajout de la catégorie.';
                }
            }
        } catch (PDOException $e) {
            error_log('Erreur lors de l\'ajout de la catégorie : ' . $e->getMessage());
            $errors[] = 'Une erreur est survenue lors de l\'ajout de la catégorie.';
        }
    }
}

include '../../templates/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Ajouter une catégorie</h1>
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
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom de la catégorie <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nom" name="nom" required 
                           value="<?php echo htmlspecialchars($nom); ?>">
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" 
                              rows="3"><?php echo htmlspecialchars($description); ?></textarea>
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
