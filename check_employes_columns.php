<?php
$pdo = new PDO('mysql:host=localhost;dbname=btp_management;charset=utf8mb4', 'root', '');
$result = $pdo->query("SHOW COLUMNS FROM employes");
while($row = $result->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . " | " . $row['Type'] . " | " . $row['Null'] . "\n";
}
?>
