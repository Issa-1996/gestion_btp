<?php
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Initialiser les variables
$task = [
    'title' => '',
    'description' => '',
    'projet_id' => null,
    'due_date' => date('Y-m-d'),
    'priority' => 'medium',
    'status' => 'pending',
    'assigned_to' => null
];

$errors = [];

// Récupérer la liste des projets et des utilisateurs pour les listes déroulantes
try {
    error_log('Tentative de récupération des projets...');
    $projets = $pdo->query("SELECT id, name FROM projets ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    error_log('Projets récupérés : ' . count($projets));
    
    error_log('Tentative de récupération des utilisateurs...');
    $users = $pdo->query("SELECT id, first_name, last_name FROM users ORDER BY last_name, first_name")->fetchAll(PDO::FETCH_ASSOC);
    error_log('Utilisateurs récupérés : ' . count($users));
    
    // Vérifier les données récupérées
    if (empty($projets)) {
        error_log('Aucun projet trouvé dans la base de données.');
    }
    
    if (empty($users)) {
        error_log('Aucun utilisateur trouvé dans la base de données.');
    }
    
} catch (PDOException $e) {
    error_log('ERREUR DÉTAILLÉE:');
    error_log('Message : ' . $e->getMessage());
    error_log('Code : ' . $e->getCode());
    error_log('Fichier : ' . $e->getFile());
    error_log('Ligne : ' . $e->getLine());
    error_log('Trace : ' . $e->getTraceAsString());
    
    $_SESSION['error'] = 'Une erreur est survenue lors du chargement des données : ' . $e->getMessage();
    header('Location: index.php');
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation et nettoyage des données
    $task['title'] = trim($_POST['title'] ?? '');
    $task['description'] = trim($_POST['description'] ?? '');
    $task['projet_id'] = !empty($_POST['projet_id']) ? (int)$_POST['projet_id'] : null;
    $task['due_date'] = !empty($_POST['due_date']) ? $_POST['due_date'] : null;
    $task['priority'] = in_array($_POST['priority'] ?? '', ['low', 'medium', 'high']) ? $_POST['priority'] : 'medium';
    $task['status'] = in_array($_POST['status'] ?? '', ['pending', 'in_progress', 'completed']) ? $_POST['status'] : 'pending';
    $task['assigned_to'] = !empty($_POST['assigned_to']) ? (int)$_POST['assigned_to'] : null;

    // Validation
    if (empty($task['title'])) {
        $errors[] = "Le titre est obligatoire.";
    }
    if (empty($task['due_date'])) {
        $errors[] = "La date d'échéance est obligatoire.";
    } elseif (strtotime($task['due_date']) < strtotime('today')) {
        $errors[] = "La date d'échéance ne peut pas être dans le passé.";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $sql = "INSERT INTO tasks (
                        title, description, projet_id, due_date, 
                        priority, status, assigned_to, created_at, updated_at
                    ) VALUES (
                        :title, :description, :projet_id, :due_date, 
                        :priority, :status, :assigned_to, NOW(), NOW()
                    )";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title' => $task['title'],
                ':description' => $task['description'],
                ':projet_id' => $task['projet_id'],
                ':due_date' => $task['due_date'],
                ':priority' => $task['priority'],
                ':status' => $task['status'],
                ':assigned_to' => $task['assigned_to']
            ]);

            $pdo->commit();
            
            $_SESSION['success'] = "La tâche a été ajoutée avec succès.";
            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log('Erreur lors de l\'ajout de la tâche : ' . $e->getMessage());
            $errors[] = "Une erreur est survenue lors de l'ajout de la tâche.";
        }
    }
}

// Inclure l'en-tête
include '../../templates/header.php';
?>

<div class="container">
    <div class="mb-4">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <h1>Ajouter une tâche</h1>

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
                <?php echo csrfField(); ?>
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   value="<?php echo htmlspecialchars($task['title']); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="projet_id" class="form-label">Projet</label>
                            <select class="form-select" id="projet_id" name="projet_id">
                                <option value="">Sélectionnez un projet</option>
                                <?php foreach ($projets as $projet): ?>
                                    <option value="<?php echo $projet['id']; ?>"
                                        <?php echo ($task['projet_id'] == $projet['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($projet['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php 
                        echo htmlspecialchars($task['description']); 
                    ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="due_date" class="form-label">Date d'échéance <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="due_date" name="due_date" required
                                   min="<?php echo date('Y-m-d'); ?>"
                                   value="<?php echo htmlspecialchars($task['due_date']); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="low" <?php echo $task['priority'] === 'low' ? 'selected' : ''; ?>>Basse</option>
                                <option value="medium" <?php echo $task['priority'] === 'medium' ? 'selected' : ''; ?>>Moyenne</option>
                                <option value="high" <?php echo $task['priority'] === 'high' ? 'selected' : ''; ?>>Haute</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="pending" <?php echo $task['status'] === 'pending' ? 'selected' : ''; ?>>À faire</option>
                                <option value="in_progress" <?php echo $task['status'] === 'in_progress' ? 'selected' : ''; ?>>En cours</option>
                                <option value="completed" <?php echo $task['status'] === 'completed' ? 'selected' : ''; ?>>Terminée</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="assigned_to" class="form-label">Assigné à</label>
                            <select class="form-select" id="assigned_to" name="assigned_to">
                                <option value="">Non assigné</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?php echo $user['id']; ?>"
                                        <?php echo ($task['assigned_to'] == $user['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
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
