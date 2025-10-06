<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

$logFile = __DIR__ . '/logs/app.log';

// Vérifier si le fichier de log existe
if (!file_exists($logFile)) {
    die("<div style='color: red;'>Le fichier de log n'existe pas à l'emplacement : " . htmlspecialchars($logFile) . "</div>");
}

// Vérifier les permissions
if (!is_readable($logFile)) {
    die("<div style='color: red;'>Impossible de lire le fichier de log. Vérifiez les permissions.</div>");
}

// Lire le contenu du fichier de log
$logContent = file_get_contents($logFile);

if ($logContent === false) {
    die("<div style='color: red;'>Erreur lors de la lecture du fichier de log.</div>");
}

// Afficher le contenu du log avec un formatage
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs de l'application</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .log-entry {
            margin-bottom: 5px;
            padding: 5px;
            border-left: 3px solid #ddd;
            padding-left: 10px;
        }
        .error {
            color: #d9534f;
            border-left-color: #d9534f;
        }
        .warning {
            color: #f0ad4e;
            border-left-color: #f0ad4e;
        }
        .info {
            color: #5bc0de;
            border-left-color: #5bc0de;
        }
        .success {
            color: #5cb85c;
            border-left-color: #5cb85c;
        }
        pre {
            white-space: pre-wrap;
            word-wrap: break-word;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 3px;
            border: 1px solid #eee;
        }
        .actions {
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.42857143;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            cursor: pointer;
            background-image: none;
            border: 1px solid transparent;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 5px;
        }
        .btn-primary {
            color: #fff;
            background-color: #337ab7;
            border-color: #2e6da4;
        }
        .btn-danger {
            color: #fff;
            background-color: #d9534f;
            border-color: #d43f3a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Logs de l'application</h1>
        
        <div class="actions">
            <a href="?action=refresh" class="btn btn-primary">Actualiser</a>
            <a href="?action=clear" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir effacer les logs ?');">Effacer les logs</a>
        </div>
        
        <div class="log-entries">
            <?php
            // Gérer les actions
            if (isset($_GET['action'])) {
                if ($_GET['action'] === 'clear' && file_put_contents($logFile, '') !== false) {
                    echo "<div style='color: green; margin-bottom: 20px;'>Les logs ont été effacés avec succès.</div>";
                    $logContent = '';
                }
            }
            
            // Afficher les logs
            if (empty($logContent)) {
                echo "<div class='log-entry info'>Aucune entrée de log disponible.</div>";
            } else {
                $lines = explode("\n", $logContent);
                foreach ($lines as $line) {
                    if (empty(trim($line))) continue;
                    
                    $class = 'info';
                    if (stripos($line, 'error') !== false || stripos($line, 'erreur') !== false) {
                        $class = 'error';
                    } elseif (stripos($line, 'warning') !== false || stripos($line, 'avertissement') !== false) {
                        $class = 'warning';
                    } elseif (stripos($line, 'success') !== false || stripos($line, 'succès') !== false) {
                        $class = 'success';
                    }
                    
                    // Détecter si la ligne contient des données de débogage
                    if (strpos($line, 'Array') === 0 || strpos($line, '===') === 0) {
                        echo "<div class='log-entry debug'><pre>" . htmlspecialchars($line) . "</pre></div>\n";
                    } else {
                        echo "<div class='log-entry $class'>" . nl2br(htmlspecialchars($line)) . "</div>\n";
                    }
                }
            }
            ?>
        </div>
    </div>
</body>
</html>
