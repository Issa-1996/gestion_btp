<?php
// Configuration de la connexion à la base de données
$host = 'localhost';
$dbname = 'btp_management';
$username = 'root';
$password = '';

// Création de la connexion
$conn = new mysqli($host, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

// Requête pour obtenir la structure de la table employes
$sql = "SHOW CREATE TABLE employes";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Afficher la structure de la table
    $row = $result->fetch_assoc();
    echo "<h2>Structure de la table employes :</h2>";
    echo "<pre>" . htmlspecialchars($row["Create Table"]) . "</pre>";
} else {
    echo "La table 'employes' n'existe pas.";
}

// Fermer la connexion
$conn->close();
?>
