<?php
// Afficher le contenu du fichier de log des erreurs PHP
$error_log = ini_get('error_log');

if ($error_log && file_exists($error_log)) {
    echo "<h2>Contenu du fichier de log des erreurs PHP ($error_log)</h2>";
    echo "<pre>" . htmlspecialchars(file_get_contents($error_log)) . "</pre>";
} else {
    echo "<p>Le fichier de log des erreurs n'a pas pu être trouvé ou est vide.</p>";
    echo "<p>Chemin du fichier de log : " . ($error_log ? htmlspecialchars($error_log) : 'Non défini') . "</p>";
}

// Lien pour retourner à la page de connexion
echo "<p><a href='/btp/login.php'>Retour à la page de connexion</a></p>";
?>
