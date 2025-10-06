<?php
/**
 * Gestionnaire de logs amélioré
 */

class Logger {
    private static $instance = null;
    private $logFile;
    private $enabled = true;
    
    // Empêcher l'instanciation directe
    private function __construct() {
        $this->initLogFile();
    }
    
    // Méthode pour obtenir l'instance singleton
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    // Initialiser le fichier de log
    private function initLogFile() {
        // Désactiver temporairement les erreurs
        $error_reporting = error_reporting(0);
        
        // Essayer différents emplacements pour les logs
        $log_dirs = [
            __DIR__ . '/../logs',          // Dossier local
            sys_get_temp_dir() . '/btp_logs',  // Dossier temporaire système
            ini_get('upload_tmp_dir') ? ini_get('upload_tmp_dir') . '/btp_logs' : null
        ];
        
        foreach ($log_dirs as $log_dir) {
            if (!$log_dir) continue;
            
            // Créer le répertoire s'il n'existe pas
            if (!file_exists($log_dir)) {
                @mkdir($log_dir, 0777, true);
            }
            
            // Vérifier si le répertoire est accessible en écriture
            if (is_dir($log_dir) && is_writable($log_dir)) {
                $this->logFile = rtrim(str_replace('\\', '/', $log_dir), '/') . '/app.log';
                break;
            }
        }
        
        // Si aucun dossier n'est accessible, désactiver les logs
        if (!$this->logFile) {
            $this->enabled = false;
            error_log("[Logger] Aucun dossier de log accessible. Les logs seront désactivés.");
        }
        
        // Restaurer le niveau d'erreur
        error_reporting($error_reporting);
    }
    
    // Écrire un message dans le log
    public function log($message, $level = 'INFO') {
        if (!$this->enabled) {
            return false;
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = sprintf(
            "[%s] %s: %s\n",
            $timestamp,
            strtoupper($level),
            is_string($message) ? $message : print_r($message, true)
        );
        
        // Écrire dans le fichier de log
        $result = @file_put_contents($this->logFile, $logMessage, FILE_APPEND);
        
        // Si l'écriture échoue, essayer de corriger les permissions
        if ($result === false && file_exists($this->logFile)) {
            @chmod($this->logFile, 0666);
            $result = @file_put_contents($this->logFile, $logMessage, FILE_APPEND);
        }
        
        // Si on ne peut toujours pas écrire, utiliser error_log()
        if ($result === false) {
            error_log("[Logger] Impossible d'écrire dans le fichier de log: " . $this->logFile);
            return false;
        }
        
        // En mode debug, afficher également dans la sortie
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            echo "<!-- LOG: " . htmlspecialchars($logMessage) . " -->\n";
        }
        
        return true;
    }
    
    // Méthodes pratiques pour différents niveaux de log
    public static function info($message) {
        return self::getInstance()->log($message, 'INFO');
    }
    
    public static function error($message) {
        return self::getInstance()->log($message, 'ERROR');
    }
    
    public static function debug($message) {
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            return self::getInstance()->log($message, 'DEBUG');
        }
        return true;
    }
    
    // Obtenir l'emplacement du fichier de log
    public static function getLogFilePath() {
        $instance = self::getInstance();
        return $instance->enabled ? $instance->logFile : null;
    }
    
    // Vider le fichier de log
    public static function clearLog() {
        $instance = self::getInstance();
        if ($instance->enabled && file_exists($instance->logFile)) {
            return @file_put_contents($instance->logFile, '') !== false;
        }
        return false;
    }
}

// Fonction d'aide pour une utilisation plus simple
function log_message($message, $level = 'INFO') {
    return Logger::getInstance()->log($message, $level);
}

// Initialiser le logger au chargement du fichier
Logger::getInstance();
