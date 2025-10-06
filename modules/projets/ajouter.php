<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Initialiser les variables
$name = $description = $start_date = $end_date = $status = $budget = $client_id = '';
$name_err = $start_date_err = $budget_err = '';
$clients = [];

// Récupérer la liste des clients pour le select
$sql = "SELECT id, name FROM clients ORDER BY name ASC";
$stmt = $pdo->query($sql);
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement des données du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validation du nom
    if (empty(trim($_POST["name"]))) {
        $name_err = "Veuillez entrer un nom pour le projet.";
    } else {
        $name = trim($_POST["name"]);
    }
    
    // Validation de la date de début
    if (empty(trim($_POST["start_date"]))) {
        $start_date_err = "Veuillez sélectionner une date de début.";
    } else {
        $start_date = trim($_POST["start_date"]);
    }
    
    // Validation du budget
    if (!empty($_POST["budget"]) && !is_numeric($_POST["budget"])) {
        $budget_err = "Le budget doit être un nombre valide.";
    }
    
    // Récupération des autres champs
    $description = $_POST["description"] ?? '';
    $end_date = !empty($_POST["end_date"]) ? trim($_POST["end_date"]) : null;
    $status = $_POST["status"] ?? 'pending';
    $budget = !empty($_POST["budget"]) ? (float)$_POST["budget"] : 0.00;
    $client_id = !empty($_POST["client_id"]) ? (int)$_POST["client_id"] : null;
    
    // Si pas d'erreurs de validation, insertion en base
    if (empty($name_err) && empty($start_date_err) && empty($budget_err)) {
        try {
            $sql = "INSERT INTO projets (name, description, start_date, end_date, status, budget, client_id, created_by) 
                    VALUES (:name, :description, :start_date, :end_date, :status, :budget, :client_id, :created_by)";
                    
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':start_date' => $start_date,
                ':end_date' => $end_date,
                ':status' => $status,
                ':budget' => $budget,
                ':client_id' => $client_id,
                ':created_by' => $_SESSION['user_id']
            ]);
            
            $_SESSION['success'] = "Le projet a été créé avec succès.";
            header("Location: index.php");
            exit();
            
        } catch (PDOException $e) {
            error_log('Erreur lors de la création du projet : ' . $e->getMessage());
            $error_message = "Une erreur est survenue lors de la création du projet. Veuillez réessayer.";
        }
    }
}

include '../../templates/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Ajouter un nouveau projet</h1>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <?php echo csrfField(); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom du projet *</label>
                                    <input type="text" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" 
                                           id="name" name="name" value="<?php echo $name; ?>">
                                    <div class="invalid-feedback"><?php echo $name_err; ?></div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="client_id" class="form-label">Client *</label>
                                    <select class="form-select" id="client_id" name="client_id" required>
                                        <option value="">Sélectionner un client...</option>
                                        <?php foreach ($clients as $client): ?>
                                            <option value="<?php echo $client['id']; ?>" 
                                                <?php echo ($client_id == $client['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($client['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text">
                                        <a href="../clients/ajouter.php" target="_blank">Ajouter un nouveau client</a>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Date de début *</label>
                                    <input type="date" class="form-control <?php echo (!empty($start_date_err)) ? 'is-invalid' : ''; ?>" 
                                           id="start_date" name="start_date" value="<?php echo $start_date; ?>">
                                    <div class="invalid-feedback"><?php echo $start_date_err; ?></div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">Date de fin prévue</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" 
                                           value="<?php echo $end_date; ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Statut</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="pending" <?php echo ($status == 'pending') ? 'selected' : ''; ?>>En attente</option>
                                        <option value="in_progress" <?php echo ($status == 'in_progress') ? 'selected' : ''; ?>>En cours</option>
                                        <option value="on_hold" <?php echo ($status == 'on_hold') ? 'selected' : ''; ?>>En pause</option>
                                        <option value="completed" <?php echo ($status == 'completed') ? 'selected' : ''; ?>>Terminé</option>
                                        <option value="cancelled" <?php echo ($status == 'cancelled') ? 'selected' : ''; ?>>Annulé</option>
                                    </select>
                                </div>
                                

                                
                                <div class="mb-3">
                                    <label for="budget" class="form-label">Budget (€) *</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" 
                                               class="form-control <?php echo (!empty($budget_err)) ? 'is-invalid' : ''; ?>" 
                                               id="budget" name="budget" 
                                               value="<?php echo $budget; ?>" required>
                                        <span class="input-group-text">€</span>
                                        <div class="invalid-feedback"><?php echo $budget_err; ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4"><?php echo $description; ?></textarea>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="reset" class="btn btn-secondary me-md-2">Réinitialiser</button>
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>
