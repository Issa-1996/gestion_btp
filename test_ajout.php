<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrer la session
session_start();

// Simuler un utilisateur connecté
$_SESSION['user_id'] = 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test d'ajout de matériau</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Test d'ajout de matériau</h1>
        <div class="alert alert-info">
            Si cette page s'affiche correctement, le problème vient du code PHP ou de la configuration du serveur.
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Formulaire de test</h5>
            </div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label for="test" class="form-label">Champ de test</label>
                        <input type="text" class="form-control" id="test" placeholder="Tapez quelque chose...">
                    </div>
                    <button type="submit" class="btn btn-primary">Tester</button>
                </form>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="modules/materiaux/ajouter.php" class="btn btn-secondary">
                Essayer d'accéder au formulaire d'ajout
            </a>
            <a href="modules/materiaux/" class="btn btn-outline-secondary ms-2">
                Voir la liste des matériaux
            </a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
