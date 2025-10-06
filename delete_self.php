<?php
// Script pour supprimer ce fichier et les fichiers de réinitialisation
$files_to_delete = [
    __DIR__ . '/reset_admin_password.php',
    __DIR__ . '/check_users.php',
    __DIR__ . '/create_admin_sql.php',
    __FILE__  // Ce fichier se supprimera lui-même
];

foreach ($files_to_delete as $file) {
    if (file_exists($file)) {
        @unlink($file);
    }
}

echo 'Fichiers de réinitialisation supprimés avec succès.';
?>
