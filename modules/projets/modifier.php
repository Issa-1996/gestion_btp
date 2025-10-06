<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'ID du projet est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID de projet non valide.";
    header('Location: index.php');
    exit;
}

$project_id = (int)$_GET['id'];
$error = '';
$success = '';

// Récupérer les données du projet
try {
    $stmt = $pdo->prepare("SELECT * FROM projets WHERE id = :id");
    $stmt->execute([':id' => $project_id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$project) {
        $_SESSION['error'] = "Projet non trouvé.";
        header('Location: index.php');
        exit;
    }

    // Récupérer la liste des clients pour le select
    $clientsStmt = $pdo->query("SELECT id, name FROM clients ORDER BY name");
    $clients = $clientsStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération du projet : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors du chargement du projet.';
    header('Location: index.php');
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $start_date = trim($_POST['start_date'] ?? '');
    $end_date = !empty($_POST['end_date']) ? trim($_POST['end_date']) : null;
    $status = trim($_POST['status'] ?? 'pending');
    $budget = !empty($_POST['budget']) ? (float)str_replace(',', '.', $_POST['budget']) : 0;
    $client_id = !empty($_POST['client_id']) ? (int)$_POST['client_id'] : null;

    // Validation
    if (empty($name)) {
        $error = "Le nom du projet est obligatoire.";
    } elseif (empty($start_date)) {
        $error = "La date de début est obligatoire.";
    } else {
        try {
            $pdo->beginTransaction();

            $sql = "UPDATE projets SET 
                    name = :name,
                    description = :description,
                    start_date = :start_date,
                    end_date = :end_date,
                    status = :status,
                    budget = :budget,
                    client_id = :client_id,
                    updated_at = NOW()
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':start_date' => $start_date,
                ':end_date' => $end_date,
                ':status' => $status,
                ':budget' => $budget,
                ':client_id' => $client_id,
                ':id' => $project_id
            ]);

            $pdo->commit();
            
            $_SESSION['success'] = "Le projet a été mis à jour avec succès.";
            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log('Erreur lors de la mise à jour du projet : ' . $e->getMessage());
            $error = "Une erreur est survenue lors de la mise à jour du projet.";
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

    <h1>Modifier le projet</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="post" action="">
                <?php echo csrfField(); ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Nom du projet *</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="<?php echo htmlspecialchars($project['name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" 
                              rows="3"><?php echo htmlspecialchars($project['description']); ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Date de début *</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="<?php echo htmlspecialchars($project['start_date']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="end_date" class="form-label">Date de fin prévue</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="<?php echo htmlspecialchars($project['end_date']); ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="client_id" class="form-label">Client *</label>
                    <select class="form-select" id="client_id" name="client_id" required>
                        <option value="">Sélectionner un client...</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?php echo $client['id']; ?>" 
                                <?php echo ($client['id'] == $project['client_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($client['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">Statut *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" <?php echo ($project['status'] == 'pending') ? 'selected' : ''; ?>>En attente</option>
                                <option value="in_progress" <?php echo ($project['status'] == 'in_progress') ? 'selected' : ''; ?>>En cours</option>
                                <option value="on_hold" <?php echo ($project['status'] == 'on_hold') ? 'selected' : ''; ?>>En pause</option>
                                <option value="completed" <?php echo ($project['status'] == 'completed') ? 'selected' : ''; ?>>Terminé</option>
                                <option value="cancelled" <?php echo ($project['status'] == 'cancelled') ? 'selected' : ''; ?>>Annulé</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="budget" class="form-label">Budget (€)</label>
                            <input type="number" step="0.01" class="form-control" id="budget" name="budget" 
                                   value="<?php echo htmlspecialchars($project['budget']); ?>">
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>