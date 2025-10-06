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
$error = '';

// Récupérer les données de l'employé
try {
    $stmt = $pdo->prepare("SELECT * FROM employes WHERE id = :id");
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

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $code_postal = trim($_POST['code_postal'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $pays = trim($_POST['pays'] ?? 'France');
    $date_naissance = !empty($_POST['date_naissance']) ? $_POST['date_naissance'] : null;
    $lieu_naissance = trim($_POST['lieu_naissance'] ?? '');
    $numero_secu = trim($_POST['numero_secu'] ?? '');
    $poste = trim($_POST['poste'] ?? '');
    $date_embauche = $_POST['date_embauche'] ?? date('Y-m-d');
    $salaire = !empty($_POST['salaire']) ? (float)str_replace(',', '.', $_POST['salaire']) : null;
    $statut = $_POST['statut'] ?? 'CDI';

    // Validation des champs obligatoires
    if (empty($nom) || empty($prenom) || empty($email) || empty($poste) || empty($date_embauche)) {
        $error = "Tous les champs obligatoires doivent être remplis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'adresse email n'est pas valide.";
    } else {
        try {
            $pdo->beginTransaction();

            $sql = "UPDATE employes SET 
                    nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    telephone = :telephone,
                    adresse = :adresse,
                    code_postal = :code_postal,
                    ville = :ville,
                    pays = :pays,
                    date_naissance = :date_naissance,
                    lieu_naissance = :lieu_naissance,
                    numero_secu = :numero_secu,
                    poste = :poste,
                    date_embauche = :date_embauche,
                    salaire = :salaire,
                    statut = :statut,
                    updated_at = NOW()
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':telephone' => $telephone,
                ':adresse' => $adresse,
                ':code_postal' => $code_postal,
                ':ville' => $ville,
                ':pays' => $pays,
                ':date_naissance' => $date_naissance,
                ':lieu_naissance' => $lieu_naissance,
                ':numero_secu' => $numero_secu,
                ':poste' => $poste,
                ':date_embauche' => $date_embauche,
                ':salaire' => $salaire,
                ':statut' => $statut,
                ':id' => $employe_id
            ]);

            $pdo->commit();
            
            $_SESSION['success'] = "Les informations de l'employé ont été mises à jour avec succès.";
            header('Location: voir.php?id=' . $employe_id);
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log('Erreur lors de la mise à jour de l\'employé : ' . $e->getMessage());
            $error = "Une erreur est survenue lors de la mise à jour des informations de l'employé.";
        }
    }
}

include '../../templates/header.php';
?>

<div class="container">
    <div class="mb-4">
        <a href="voir.php?id=<?php echo $employe_id; ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la fiche
        </a>
    </div>

    <h1>Modifier l'employé</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="post" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" required 
                                   value="<?php echo htmlspecialchars($employe['nom']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required
                                   value="<?php echo htmlspecialchars($employe['prenom']); ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?php echo htmlspecialchars($employe['email']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="telephone" name="telephone"
                                   value="<?php echo htmlspecialchars($employe['telephone'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="adresse" class="form-label">Adresse</label>
                    <input type="text" class="form-control" id="adresse" name="adresse"
                           value="<?php echo htmlspecialchars($employe['adresse'] ?? ''); ?>">
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="code_postal" class="form-label">Code postal</label>
                            <input type="text" class="form-control" id="code_postal" name="code_postal"
                                   value="<?php echo htmlspecialchars($employe['code_postal'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="ville" class="form-label">Ville</label>
                            <input type="text" class="form-control" id="ville" name="ville"
                                   value="<?php echo htmlspecialchars($employe['ville'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="pays" class="form-label">Pays</label>
                            <input type="text" class="form-control" id="pays" name="pays" 
                                   value="<?php echo htmlspecialchars($employe['pays'] ?? 'France'); ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date_naissance" class="form-label">Date de naissance</label>
                            <input type="date" class="form-control" id="date_naissance" name="date_naissance"
                                   value="<?php echo htmlspecialchars($employe['date_naissance'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="lieu_naissance" class="form-label">Lieu de naissance</label>
                            <input type="text" class="form-control" id="lieu_naissance" name="lieu_naissance"
                                   value="<?php echo htmlspecialchars($employe['lieu_naissance'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="numero_secu" class="form-label">Numéro de sécurité sociale</label>
                    <input type="text" class="form-control" id="numero_secu" name="numero_secu"
                           value="<?php echo htmlspecialchars($employe['numero_secu'] ?? ''); ?>">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="poste" class="form-label">Poste <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="poste" name="poste" required
                                   value="<?php echo htmlspecialchars($employe['poste']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                            <select class="form-select" id="statut" name="statut" required>
                                <option value="CDI" <?php echo ($employe['statut'] ?? '') == 'CDI' ? 'selected' : ''; ?>>CDI</option>
                                <option value="CDD" <?php echo ($employe['statut'] ?? '') == 'CDD' ? 'selected' : ''; ?>>CDD</option>
                                <option value="Interim" <?php echo ($employe['statut'] ?? '') == 'Interim' ? 'selected' : ''; ?>>Intérim</option>
                                <option value="Stagiaire" <?php echo ($employe['statut'] ?? '') == 'Stagiaire' ? 'selected' : ''; ?>>Stagiaire</option>
                                <option value="Autre" <?php echo ($employe['statut'] ?? '') == 'Autre' ? 'selected' : ''; ?>>Autre</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date_embauche" class="form-label">Date d'embauche <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date_embauche" name="date_embauche" required
                                   value="<?php echo htmlspecialchars($employe['date_embauche']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="salaire" class="form-label">Salaire brut annuel</label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control" id="salaire" name="salaire"
                                       value="<?php echo htmlspecialchars($employe['salaire'] ?? ''); ?>">
                                <span class="input-group-text">€</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>