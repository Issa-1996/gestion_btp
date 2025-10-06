<?php
// Configuration de la connexion à la base de données
$host = 'localhost';
$dbname = 'btp_management';
$username = 'root';
$password = '';

try {
    // Connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Vérifier si la table existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'employes'");
    
    if ($stmt->rowCount() > 0) {
        echo "La table 'employes' existe.\n\n";
        
        // Récupérer les colonnes une par une
        $columns = ['id', 'nom', 'prenom', 'email', 'telephone', 'adresse', 'code_postal', 
                   'ville', 'pays', 'date_naissance', 'lieu_naissance', 'numero_secu', 
                   'poste', 'date_embauche', 'salaire', 'statut', 'created_at', 'updated_at'];
        
        foreach ($columns as $column) {
            try {
                $stmt = $pdo->query("SELECT $column FROM employes LIMIT 1");
                echo "- $column: Existe (peut être sélectionné)\n";
            } catch (PDOException $e) {
                echo "- $column: N'existe pas ou erreur d'accès\n";
            }
        }
    } else {
        echo "La table 'employes' n'existe pas.\n";
    }
    
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage() . "\n";
}
?>
