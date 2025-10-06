<?php
// Initialiser la session et inclure la configuration
require_once __DIR__ . '/../../config/init.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/login.php');
    exit;
}

$error = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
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
            // Activer temporairement l'affichage des erreurs SQL
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
            
            // Vérifier les doublons avant l'insertion
            $pdo->beginTransaction();
            
            // Vérifier si le numéro de sécurité sociale existe déjà
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM employes WHERE numero_secu = ?");
            $stmt->execute([$numero_secu]);
            if ($stmt->fetchColumn() > 0) {
                throw new PDOException("Le numéro de sécurité sociale est déjà utilisé par un autre employé.", 1062);
            }
            
            // Vérifier si l'email existe déjà
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM employes WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                throw new PDOException("L'adresse email est déjà utilisée par un autre employé.", 1062);
            }

            // Préparation de la requête d'insertion
            $sql = "INSERT INTO employes (
                        nom, prenom, email, telephone, adresse, code_postal, ville, pays,
                        date_naissance, lieu_naissance, numero_secu, poste, date_embauche,
                        salaire, statut
                    ) VALUES (
                        :nom, :prenom, :email, :telephone, :adresse, :code_postal, :ville, :pays,
                        :date_naissance, :lieu_naissance, :numero_secu, :poste, :date_embauche,
                        :salaire, :statut
                    )";

            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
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
                ':statut' => $statut
            ]);
            
            if ($result === false) {
                throw new PDOException("Échec de l'insertion sans message d'erreur spécifique.");
            }
            
            $pdo->commit();
            
            $_SESSION['success'] = "L'employé a été ajouté avec succès.";
            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            
            // Journalisation détaillée de l'erreur
            $errorDetails = [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'post_data' => $_POST
            ];
            
            error_log('ERREUR AJOUT EMPLOYE: ' . print_r($errorDetails, true));
            
            // Vérifier les contraintes d'unicité
            if ($e->errorInfo[1] == 1062) { // Erreur de doublon MySQL
                $error = "Erreur : ";
                
                // Détecter quelle contrainte d'unicité a échoué
                if (strpos($e->getMessage(), 'numero_secu') !== false) {
                    $error .= "Le numéro de sécurité sociale est déjà utilisé par un autre employé.";
                } elseif (strpos($e->getMessage(), 'email') !== false) {
                    $error .= "L'adresse email est déjà utilisée par un autre employé.";
                } else {
                    $error .= "Une donnée saisie est en conflit avec une contrainte d'unicité.";
                }
                
                // En mode débogage, afficher plus de détails
                if (defined('DEBUG_MODE') && DEBUG_MODE) {
                    $error .= "<br><br>Détails techniques :<br>" . 
                             htmlspecialchars($e->getMessage()) . "<br><br>" .
                             "<pre>" . print_r($errorDetails, true) . "</pre>";
                }
            } else {
                // Autre type d'erreur
                if (defined('DEBUG_MODE') && DEBUG_MODE) {
                    $error = "Erreur lors de l'ajout de l'employé :<br>" . 
                             htmlspecialchars($e->getMessage()) . "<br><br>" .
                             "<pre>" . print_r($errorDetails, true) . "</pre>";
                } else {
                    $error = "Une erreur est survenue lors de l'ajout de l'employé. " .
                             "Veuillez vérifier les données saisies et réessayer.";
                }
            }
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

    <h1>Ajouter un employé</h1>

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
                                   value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required
                                   value="<?php echo htmlspecialchars($_POST['prenom'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="telephone" name="telephone"
                                   value="<?php echo htmlspecialchars($_POST['telephone'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="adresse" class="form-label">Adresse</label>
                    <input type="text" class="form-control" id="adresse" name="adresse"
                           value="<?php echo htmlspecialchars($_POST['adresse'] ?? ''); ?>">
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="code_postal" class="form-label">Code postal</label>
                            <input type="text" class="form-control" id="code_postal" name="code_postal"
                                   value="<?php echo htmlspecialchars($_POST['code_postal'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="ville" class="form-label">Ville</label>
                            <input type="text" class="form-control" id="ville" name="ville"
                                   value="<?php echo htmlspecialchars($_POST['ville'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="pays" class="form-label">Pays</label>
                            <input type="text" class="form-control" id="pays" name="pays" value="France"
                                   value="<?php echo htmlspecialchars($_POST['pays'] ?? 'France'); ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date_naissance" class="form-label">Date de naissance</label>
                            <input type="date" class="form-control" id="date_naissance" name="date_naissance"
                                   value="<?php echo htmlspecialchars($_POST['date_naissance'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="lieu_naissance" class="form-label">Lieu de naissance</label>
                            <input type="text" class="form-control" id="lieu_naissance" name="lieu_naissance"
                                   value="<?php echo htmlspecialchars($_POST['lieu_naissance'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="numero_secu" class="form-label">Numéro de sécurité sociale</label>
                    <input type="text" class="form-control" id="numero_secu" name="numero_secu"
                           value="<?php echo htmlspecialchars($_POST['numero_secu'] ?? ''); ?>">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="poste" class="form-label">Poste <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="poste" name="poste" required
                                   value="<?php echo htmlspecialchars($_POST['poste'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                            <select class="form-select" id="statut" name="statut" required>
                                <option value="CDI" <?php echo ($_POST['statut'] ?? '') == 'CDI' ? 'selected' : ''; ?>>CDI</option>
                                <option value="CDD" <?php echo ($_POST['statut'] ?? '') == 'CDD' ? 'selected' : ''; ?>>CDD</option>
                                <option value="Interim" <?php echo ($_POST['statut'] ?? '') == 'Interim' ? 'selected' : ''; ?>>Intérim</option>
                                <option value="Stagiaire" <?php echo ($_POST['statut'] ?? '') == 'Stagiaire' ? 'selected' : ''; ?>>Stagiaire</option>
                                <option value="Autre" <?php echo ($_POST['statut'] ?? '') == 'Autre' ? 'selected' : ''; ?>>Autre</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date_embauche" class="form-label">Date d'embauche <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date_embauche" name="date_embauche" required
                                   value="<?php echo htmlspecialchars($_POST['date_embauche'] ?? date('Y-m-d')); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="salaire" class="form-label">Salaire brut annuel</label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control" id="salaire" name="salaire"
                                       value="<?php echo htmlspecialchars($_POST['salaire'] ?? ''); ?>">
                                <span class="input-group-text">€</span>
                            </div>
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