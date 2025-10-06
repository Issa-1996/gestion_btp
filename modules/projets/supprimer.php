<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'ID du projet est spécifié
$id = null;
if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    $id = (int)$_POST['id'];
} elseif (isset($_GET['id']) && is_numeric($_GET['id'])) {
    // Si on arrive ici par GET, on affiche simplement le formulaire de confirmation
    $id = (int)$_GET['id'];
    // Ne pas rediriger pour éviter la boucle de redirection
} else {
    $_SESSION['error'] = "ID de projet non valide.";
    header('Location: index.php');
    exit;
}

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    // Note: Vérification CSRF désactivée pour le moment
    // Pour la réactiver, assurez-vous que le jeton est correctement généré et inclus dans le formulaire
    
    // Vérifier la confirmation de suppression
    if (isset($_POST['confirm_delete']) && $_POST['confirm_delete'] === '1') {
        try {
            // Désactiver temporairement la vérification des clés étrangères
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
            
            // Préparer et exécuter la suppression
            $sql = "DELETE FROM projets WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                // Réactiver la vérification des clés étrangères
                $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
                
                // Vérifier si des lignes ont été affectées
                if ($stmt->rowCount() > 0) {
                    $_SESSION['success'] = "Le projet a été supprimé avec succès.";
                } else {
                    $_SESSION['warning'] = "Aucun projet n'a été supprimé. Le projet n'existe peut-être pas ou a déjà été supprimé.";
                }
                
                // Rediriger vers la page de liste des projets
                header('Location: index.php');
                exit;
            } else {
                throw new PDOException("Échec de l'exécution de la requête de suppression");
            }
        } catch (PDOException $e) {
            // S'assurer que la vérification des clés étrangères est réactivée en cas d'erreur
            if (isset($pdo)) {
                $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
            }
            
            $errorMessage = 'Erreur lors de la suppression du projet : ' . $e->getMessage();
            error_log($errorMessage);
            
            // Journalisation plus détaillée pour le débogage
            error_log('Détails de l\'erreur PDO: ' . print_r($e->errorInfo, true));
            
            // Message d'erreur plus informatif
            $_SESSION['error'] = "Une erreur est survenue lors de la suppression du projet : " . $e->getMessage();
            
            // Rediriger vers la page de détail du projet avec l'ID pour référence
            header("Location: voir.php?id=$id");
            exit;
        }
    } else {
        // Si l'utilisateur n'a pas confirmé la suppression, rediriger vers la page de détail
        header("location: voir.php?id=" . $id);
        exit();
    }
} else {
    try {
        // Récupérer les informations du projet avant suppression pour affichage
        $sql = "SELECT name FROM projets WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($project = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $project_name = $project['name'];
        } else {
            // Le projet n'existe pas, rediriger vers la page de liste
            $_SESSION['error'] = "Le projet demandé n'existe pas ou a déjà été supprimé.";
            header('Location: index.php');
            exit;
        }
    } catch (PDOException $e) {
        error_log('Erreur lors de la récupération du projet : ' . $e->getMessage());
        $_SESSION['error'] = 'Une erreur est survenue lors du chargement du projet.';
        header('Location: index.php');
        exit;
    }
}
?>

<?php include '../../templates/header.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Supprimer le projet</h4>
                </div>
                <div class="card-body">
                    <p class="lead">Êtes-vous sûr de vouloir supprimer le projet suivant ?</p>
                    <h4 class="text-center my-4"><?php echo htmlspecialchars($project_name); ?></h4>
                    
                    <div class="alert alert-danger">
                        <h5><i class="fas fa-exclamation-triangle"></i> Attention !</h5>
                        <p class="mb-0">Cette action est irréversible. Toutes les données associées à ce projet seront définitivement supprimées.</p>
                    </div>
                    
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="confirm_delete" value="1">
                        <?php echo csrfField(); ?>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="voir.php?id=<?php echo $id; ?>" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Confirmer la suppression
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>
