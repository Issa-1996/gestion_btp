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

// Vérifier si la table employes existe
$result = $conn->query("SHOW TABLES LIKE 'employes'");

if ($result->num_rows > 0) {
    echo "La table 'employes' existe.\n";
    
    // Afficher les colonnes de la table
    $columns = $conn->query("SHOW COLUMNS FROM employes");
    echo "\nColonnes de la table 'employes' :\n";
    while($row = $columns->fetch_assoc()) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "La table 'employes' n'existe pas.\n";
}

// Fermer la connexion
$conn->close();
?>
