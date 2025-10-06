<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

// Vérifier si l'ID de l'employé est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID d'employé non valide.";
    header('Location: index.php');
    exit;
}

$employe_id = (int)$_GET['id'];

try {
    // Récupérer les détails de l'employé
    $sql = "SELECT * FROM employes WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $employe_id]);
    $employe = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$employe) {
        $_SESSION['error'] = "Employé non trouvé.";
        header('Location: index.php');
        exit;
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération de l\'employé : ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors du chargement des informations de l\'employé.';
    header('Location: index.php');
    exit;
}

// Fonction pour formater la date
function formatDate($date) {
    if (empty($date)) return 'Non spécifié';
    return date('d/m/Y', strtotime($date));
}

// Fonction pour formater le statut
function formatStatut($statut) {
    $statuts = [
        'CDI' => ['CDI', 'success'],
        'CDD' => ['CDD', 'primary'],
        'Interim' => ['Intérim', 'warning'],
        'Stagiaire' => ['Stagiaire', 'info'],
        'Autre' => ['Autre', 'secondary']
    ];
    
    $statut = $statuts[$statut] ?? ['Inconnu', 'dark'];
    return "<span class='badge bg-{$statut[1]}'>{$statut[0]}</span>";
}

include '../../templates/header.php';
?>

<div class="container">
    <div class="mb-4">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php 
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0"><?php echo htmlspecialchars($employe['prenom'] . ' ' . $employe['nom']); ?></h2>
            <div>
                <a href="modifier.php?id=<?php echo $employe['id']; ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Modifier
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h4>Informations personnelles</h4>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%;">Nom complet</th>
                            <td><?php echo htmlspecialchars($employe['prenom'] . ' ' . $employe['nom']); ?></td>
                        </tr>
                        <tr>
                            <th>Date de naissance</th>
                            <td><?php echo formatDate($employe['date_naissance']); ?></td>
                        </tr>
                        <tr>
                            <th>Lieu de naissance</th>
                            <td><?php echo !empty($employe['lieu_naissance']) ? htmlspecialchars($employe['lieu_naissance']) : 'Non spécifié'; ?></td>
                        </tr>
                        <tr>
                            <th>Numéro de sécurité sociale</th>
                            <td><?php echo !empty($employe['numero_secu']) ? htmlspecialchars($employe['numero_secu']) : 'Non spécifié'; ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h4>Coordonnées</h4>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%;">Email</th>
                            <td><?php echo !empty($employe['email']) ? '<a href="mailto:' . htmlspecialchars($employe['email']) . '">' . htmlspecialchars($employe['email']) . '</a>' : 'Non spécifié'; ?></td>
                        </tr>
                        <tr>
                            <th>Téléphone</th>
                            <td><?php echo !empty($employe['telephone']) ? htmlspecialchars($employe['telephone']) : 'Non spécifié'; ?></td>
                        </tr>
                        <tr>
                            <th>Adresse</th>
                            <td>
                                <?php
                                $adresse = [];
                                if (!empty($employe['adresse'])) $adresse[] = $employe['adresse'];
                                if (!empty($employe['code_postal'])) $adresse[] = $employe['code_postal'];
                                if (!empty($employe['ville'])) $adresse[] = $employe['ville'];
                                if (!empty($employe['pays'])) $adresse[] = $employe['pays'];
                                echo !empty($adresse) ? nl2br(htmlspecialchars(implode("\n", $adresse))) : 'Non spécifié';
                                ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <h4>Informations professionnelles</h4>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%;">Poste</th>
                            <td><?php echo !empty($employe['poste']) ? htmlspecialchars($employe['poste']) : 'Non spécifié'; ?></td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td><?php echo formatStatut($employe['statut']); ?></td>
                        </tr>
                        <tr>
                            <th>Date d'embauche</th>
                            <td><?php echo formatDate($employe['date_embauche']); ?></td>
                        </tr>
                        <tr>
                            <th>Ancienneté</th>
                            <td>
                                <?php
                                $embauche = new DateTime($employe['date_embauche']);
                                $aujourdhui = new DateTime();
                                $difference = $aujourdhui->diff($embauche);
                                echo $difference->y . ' an(s) et ' . $difference->m . ' mois';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Salaire brut annuel</th>
                            <td><?php echo !empty($employe['salaire']) ? number_format($employe['salaire'], 2, ',', ' ') . ' €' : 'Non spécifié'; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer text-muted">
            <small>
                Fiche créée le <?php echo date('d/m/Y à H:i', strtotime($employe['created_at'])); ?>
                <?php if ($employe['created_at'] != $employe['updated_at']): ?>
                    | Dernière mise à jour le <?php echo date('d/m/Y à H:i', strtotime($employe['updated_at'])); ?>
                <?php endif; ?>
            </small>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>