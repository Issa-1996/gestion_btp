<?php
// Activer l'affellage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure la configuration de la base de données
require_once __DIR__ . '/config/database.php';

// Fonction pour afficher le formulaire
function showForm($message = '', $isError = false) {
    $messageClass = $isError ? 'error' : 'success';
    $style = "
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type='password'] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
            border: 1px solid #d6e9c6;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
            border: 1px solid #ebccd1;
        }
    </style>
    ";

    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Changer le mot de passe administrateur</title>
        $style
    </head>
    <body>
        <h2>Changer le mot de passe administrateur</h2>";

    if (!empty($message)) {
        echo "<div class='message $messageClass'>$message</div>";
    }

    echo "
        <form method='post'>
            <div class='form-group'>
                <label for='current_password'>Mot de passe actuel :</label>
                <input type='password' id='current_password' name='current_password' required>
            </div>
            <div class='form-group'>
                <label for='new_password'>Nouveau mot de passe :</label>
                <input type='password' id='new_password' name='new_password' required>
            </div>
            <div class='form-group'>
                <label for='confirm_password'>Confirmer le nouveau mot de passe :</label>
                <input type='password' id='confirm_password' name='confirm_password' required>
            </div>
            <button type='submit'>Changer le mot de passe</button>
        </form>
    </body>
    </html>";
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Vérifier si les champs requis sont présents
        if (empty($_POST['current_password']) || empty($_POST['new_password']) || empty($_POST['confirm_password'])) {
            throw new Exception("Tous les champs sont obligatoires.");
        }

        // Vérifier si les nouveaux mots de passe correspondent
        if ($_POST['new_password'] !== $_POST['confirm_password']) {
            throw new Exception("Les nouveaux mots de passe ne correspondent pas.");
        }

        // Connexion à la base de données
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        // Récupérer le mot de passe actuel
        $stmt = $pdo->prepare("SELECT password FROM users WHERE username = 'admin' LIMIT 1");
        $stmt->execute();
        $user = $stmt->fetch();

        if (!$user) {
            throw new Exception("Utilisateur admin introuvable.");
        }

        // Vérifier le mot de passe actuel
        if (!password_verify($_POST['current_password'], $user['password'])) {
            throw new Exception("Le mot de passe actuel est incorrect.");
        }

        // Hacher le nouveau mot de passe
        $newHashedPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

        // Mettre à jour le mot de passe
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
        $stmt->execute([$newHashedPassword]);

        // Afficher un message de succès
        showForm("Le mot de passe a été changé avec succès !");

    } catch (Exception $e) {
        // Afficher le message d'erreur
        showForm($e->getMessage(), true);
    }
} else {
    // Afficher le formulaire
    showForm();
}