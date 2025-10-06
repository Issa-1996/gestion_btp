<?php
require_once __DIR__ . '/config/init.php';

try {
    // Vérifier les colonnes de la table tasks
    echo "=== Colonnes de la table 'tasks' ===<br>\n";
    $stmt = $pdo->query("SHOW COLUMNS FROM tasks");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")<br>\n";
    }
    
    // Vérifier les colonnes de la table users
    echo "<br>=== Colonnes de la table 'users' ===<br>\n";
    $stmt = $pdo->query("SHOW COLUMNS FROM users");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")<br>\n";
    }
    
    // Vérifier les colonnes de la table projets
    echo "<br>=== Colonnes de la table 'projets' ===<br>\n";
    $stmt = $pdo->query("SHOW COLUMNS FROM projets");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")<br>\n";
    }
    
} catch (PDOException $e) {
    echo "<div style='color:red;'>Erreur : " . $e->getMessage() . "</div><br>\n";
    echo "<div>Code d'erreur : " . $e->getCode() . "</div><br>\n";
    echo "<div>Fichier : " . $e->getFile() . "</div><br>\n";
    echo "<div>Ligne : " . $e->getLine() . "</div><br>\n";
}
?>
