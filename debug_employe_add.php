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
    
    // Données de test
    $data = [
        'nom' => 'Doe',
        'prenom' => 'John',
        'email' => 'john.doe@example.com',
        'telephone' => '0123456789',
        'adresse' => '123 Rue Test',
        'code_postal' => '75000',
        'ville' => 'Paris',
        'pays' => 'France',
        'date_naissance' => '1990-01-01',
        'lieu_naissance' => 'Paris',
        'numero_secu' => '1234567890123',
        'poste' => 'Développeur',
        'date_embauche' => date('Y-m-d'),
        'salaire' => 35000.00,
        'statut' => 'CDI'
    ];
    
    // Préparation de la requête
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
    $stmt->execute($data);
    
    echo "Employé ajouté avec succès !";
    
} catch (PDOException $e) {
    echo "Erreur lors de l'ajout de l'employé : " . $e->getMessage();
    
    // Afficher plus de détails sur l'erreur
    echo "\n\nDétails de l'erreur :\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
    echo "Message : " . $e->getMessage() . "\n";
    
    // Afficher la requête SQL avec les paramètres
    echo "\nRequête SQL :\n" . $sql . "\n\n";
    echo "Paramètres :\n";
    print_r($data);
}
?>
