<?php
require_once 'config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

// Définir le titre de la page
$pageTitle = 'Tableau de bord';

// Inclure l'en-tête
require_once 'includes/header.php';
?>

<h1>Tableau de bord</h1>

<div class="row mt-4">
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Projets en cours</h5>
                <p class="card-text display-4">
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM projets WHERE status = 'in_progress'");
                        $result = $stmt->fetch();
                        echo $result['total'];
                    } catch (PDOException $e) {
                        echo "0";
                        error_log("Erreur lors du comptage des projets en cours : " . $e->getMessage());
                    }
                    ?>
                </p>
                <a href="modules/projets/" class="text-white">Voir les projets <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Tâches en cours</h5>
                <p class="card-text display-4">
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM tasks WHERE status = 'in_progress'");
                        $result = $stmt->fetch();
                        echo $result['total'];
                    } catch (PDOException $e) {
                        echo "0";
                        error_log("Erreur lors du comptage des tâches en cours : " . $e->getMessage());
                    }
                    ?>
                </p>
                <a href="modules/taches/" class="text-white">Voir les tâches <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Alertes stock</h5>
                <p class="card-text display-4">
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM materials WHERE stock_quantity < min_stock_quantity");
                        $result = $stmt->fetch();
                        echo $result['total'];
                    } catch (PDOException $e) {
                        echo "0";
                        error_log("Erreur lors du comptage des alertes stock : " . $e->getMessage());
                    }
                    ?>
                </p>
                <a href="modules/materiaux/" class="text-white">Voir le stock <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                Derniers projets
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Client</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT * FROM projets ORDER BY created_at DESC LIMIT 5");
                                $projets = $stmt->fetchAll();
                                
                                if (count($projets) > 0) {
                                    foreach($projets as $project) {
                                        echo "<tr>";
                                        echo "<td><a href='/btp/modules/projets/view.php?id=" . $project['id'] . "'>" . htmlspecialchars($project['name']) . "</a></td>";
                                        echo "<td>" . htmlspecialchars($project['client_name'] ?? 'N/A') . "</td>";
                                        echo "<td><span class='badge bg-secondary'>" . htmlspecialchars($project['status'] ?? 'inconnu') . "</span></td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>Aucun projet trouvé</td></tr>";
                                }
                            } catch (PDOException $e) {
                                echo "<tr><td colspan='3'>Erreur lors du chargement des projets</td></tr>";
                                error_log("Erreur lors du chargement des derniers projets : " . $e->getMessage());
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                Tâches récentes
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Projet</th>
                                <th>Échéance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $sql = "SELECT t.*, p.name as project_name 
                                        FROM tasks t 
                                        JOIN projets p ON t.project_id = p.id 
                                        WHERE t.due_date >= CURDATE() 
                                        ORDER BY t.due_date ASC 
                                        LIMIT 5";
                                $stmt = $pdo->query($sql);
                                $tasks = $stmt->fetchAll();
                                
                                if (count($tasks) > 0) {
                                    foreach($tasks as $task) {
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($task['title'] ?? 'Sans titre') . "</td>";
                                        echo "<td>" . htmlspecialchars($task['project_name'] ?? 'N/A') . "</td>";
                                        echo "<td>" . ($task['due_date'] ? date('d/m/Y', strtotime($task['due_date'])) : 'Non définie') . "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>Aucune tâche à venir</td></tr>";
                                }
                            } catch (PDOException $e) {
                                echo "<tr><td colspan='3'>Erreur lors du chargement des tâches</td></tr>";
                                error_log("Erreur lors du chargement des tâches récentes : " . $e->getMessage());
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
