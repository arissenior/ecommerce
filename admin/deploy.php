<?php
require_once '../includes/config/database.php';
require_once '../includes/functions/auth.php';
require_once '../includes/functions/helpers.php';

redirectIfNotAdmin();

class DeploymentManager {
    private $conn;
    private $log = [];
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function deploy($version) {
        $this->log("Début du déploiement de la version {$version}");
        
        try {
            // 1. Mise en mode maintenance
            $this->enableMaintenanceMode();
            
            // 2. Sauvegarde de la base de données
            $this->backupDatabase();
            
            // 3. Application des migrations
            $this->runMigrations();
            
            // 4. Mise à jour des dépendances
            $this->updateDependencies();
            
            // 5. Nettoyage du cache
            $this->clearCache();
            
            // 6. Vérification de l'intégrité
            $this->verifyIntegrity();
            
            // 7. Sortie du mode maintenance
            $this->disableMaintenanceMode();
            
            $this->log("Déploiement terminé avec succès");
            return true;
            
        } catch (Exception $e) {
            $this->log("ERREUR: " . $e->getMessage());
            $this->rollback();
            return false;
        }
    }
    
    public function rollback($backup_file = null) {
        $this->log("Début du rollback");
        
        try {
            if ($backup_file && file_exists($backup_file)) {
                $this->restoreDatabase($backup_file);
            }
            
            $this->clearCache();
            $this->disableMaintenanceMode();
            
            $this->log("Rollback terminé");
            return true;
            
        } catch (Exception $e) {
            $this->log("ERREUR lors du rollback: " . $e->getMessage());
            return false;
        }
    }
    
    private function enableMaintenanceMode() {
        $this->log("Activation du mode maintenance");
        
        $content = "<?php\n\$maintenance = true;\n?>";
        file_put_contents(__DIR__ . '/../../maintenance.php', $content);
        
        // Mettre à jour le setting
        $query = "UPDATE settings SET value = '1' WHERE `key` = 'maintenance_mode'";
        $this->conn->exec($query);
    }
    
    private function disableMaintenanceMode() {
        $this->log("Désactivation du mode maintenance");
        
        if (file_exists(__DIR__ . '/../../maintenance.php')) {
            unlink(__DIR__ . '/../../maintenance.php');
        }
        
        $query = "UPDATE settings SET value = '0' WHERE `key` = 'maintenance_mode'";
        $this->conn->exec($query);
    }
    
    private function backupDatabase() {
        $this->log("Sauvegarde de la base de données");
        
        $backup_file = __DIR__ . '/../../backups/db_backup_' . date('Y-m-d_H-i-s') . '.sql';
        
        if (!is_dir(dirname($backup_file))) {
            mkdir(dirname($backup_file), 0755, true);
        }
        
        // Commande mysqldump (à adapter selon l'environnement)
        $command = "mysqldump -u username -p password ecommerce > " . escapeshellarg($backup_file);
        exec($command, $output, $return_code);
        
        if ($return_code !== 0) {
            throw new Exception("Échec de la sauvegarde de la base de données");
        }
        
        $this->log("Sauvegarde créée: " . basename($backup_file));
        return $backup_file;
    }
    
    private function runMigrations() {
        $this->log("Exécution des migrations");
        
        $migrations_dir = __DIR__ . '/../../sql/migrations/';
        $migrations = glob($migrations_dir . '*.sql');
        sort($migrations);
        
        foreach ($migrations as $migration) {
            $this->log("Application de: " . basename($migration));
            
            $sql = file_get_contents($migration);
            $this->conn->exec($sql);
        }
        
        $this->log("Toutes les migrations ont été appliquées");
    }
    
    private function updateDependencies() {
        $this->log("Mise à jour des dépendances");
        
        // Mettre à jour Composer (si utilisé)
        if (file_exists(__DIR__ . '/../../composer.json')) {
            exec('cd ' . __DIR__ . '/../../ && composer install --no-dev', $output, $return_code);
            
            if ($return_code !== 0) {
                throw new Exception("Échec de la mise à jour des dépendances Composer");
            }
        }
    }
    
    private function clearCache() {
        $this->log("Nettoyage du cache");
        
        $cache_dirs = [
            __DIR__ . '/../../cache/',
            __DIR__ . '/../../tmp/',
        ];
        
        foreach ($cache_dirs as $cache_dir) {
            if (is_dir($cache_dir)) {
                $this->clearDirectory($cache_dir);
            }
        }
        
        // Vider l'opcache
        if (function_exists('opcache_reset')) {
            opcache_reset();
        }
    }
    
    private function verifyIntegrity() {
        $this->log("Vérification de l'intégrité");
        
        // Vérifier que toutes les tables existent
        $required_tables = ['users', 'products', 'orders', 'categories', 'settings'];
        $existing_tables = $this->getExistingTables();
        
        foreach ($required_tables as $table) {
            if (!in_array($table, $existing_tables)) {
                throw new Exception("Table manquante: {$table}");
            }
        }
        
        // Vérifier les permissions des dossiers
        $required_dirs = [
            __DIR__ . '/../../assets/uploads/' => 'writable',
            __DIR__ . '/../../cache/' => 'writable',
            __DIR__ . '/../../backups/' => 'writable',
        ];
        
        foreach ($required_dirs as $dir => $requirement) {
            if (!is_writable($dir)) {
                throw new Exception("Dossier non accessible en écriture: {$dir}");
            }
        }
        
        $this->log("Vérification d'intégrité réussie");
    }
    
    private function getExistingTables() {
        $stmt = $this->conn->query("SHOW TABLES");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    private function restoreDatabase($backup_file) {
        $this->log("Restauration de la base de données depuis: " . basename($backup_file));
        
        // Commande mysql pour restaurer (à adapter selon l'environnement)
        $command = "mysql -u username -p password ecommerce < " . escapeshellarg($backup_file);
        exec($command, $output, $return_code);
        
        if ($return_code !== 0) {
            throw new Exception("Échec de la restauration de la base de données");
        }
        
        $this->log("Base de données restaurée avec succès");
    }
    
    private function clearDirectory($dir) {
        $files = glob($dir . '*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
    
    private function log($message) {
        $timestamp = date('Y-m-d H:i:s');
        $this->log[] = "[{$timestamp}] {$message}";
        error_log($message); // Également log dans les erreurs PHP
    }
    
    public function getLog() {
        return $this->log;
    }
}

// Traitement du déploiement
$database = new Database();
$db = $database->getConnection();

$deploymentManager = new DeploymentManager($db);
$success = false;
$message = '';

if ($_POST && isset($_POST['deploy'])) {
    $version = $_POST['version'] ?? '1.0.0';
    $success = $deploymentManager->deploy($version);
    $message = $success ? 'Déploiement réussi' : 'Échec du déploiement';
} elseif ($_POST && isset($_POST['rollback'])) {
    $backup_file = $_POST['backup_file'] ?? '';
    $success = $deploymentManager->rollback($backup_file);
    $message = $success ? 'Rollback réussi' : 'Échec du rollback';
}

$logs = $deploymentManager->getLog();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déploiement - Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .log-container {
            background: #1e1e1e;
            color: #d4d4d4;
            font-family: 'Courier New', monospace;
            max-height: 500px;
            overflow-y: auto;
            padding: 15px;
            border-radius: 5px;
        }
        .log-entry {
            margin-bottom: 5px;
        }
        .log-success { color: #4CAF50; }
        .log-error { color: #f44336; }
        .log-warning { color: #ff9800; }
        .log-info { color: #2196F3; }
    </style>
</head>
<body>
    <?php include '../includes/templates/admin_header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/templates/admin_sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="fas fa-rocket text-success me-2"></i>
                        Gestion des Déploiements
                    </h1>
                </div>

                <?php if ($message): ?>
                <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>">
                    <?php echo $message; ?>
                </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-upload me-2"></i>Nouveau Déploiement
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="post">
                                    <div class="mb-3">
                                        <label for="version" class="form-label">Version à déployer</label>
                                        <input type="text" class="form-control" id="version" name="version" 
                                               value="1.0.0" required>
                                    </div>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Le site sera mis en mode maintenance pendant le déploiement.
                                    </div>
                                    <button type="submit" name="deploy" class="btn btn-success"
                                            onclick="return confirm('Êtes-vous sûr de vouloir déployer cette version ?')">
                                        <i class="fas fa-rocket me-2"></i>Déployer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-undo me-2"></i>Rollback
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="post">
                                    <div class="mb-3">
                                        <label for="backup_file" class="form-label">Fichier de sauvegarde</label>
                                        <select class="form-select" id="backup_file" name="backup_file">
                                            <option value="">Sélectionner une sauvegarde...</option>
                                            <?php
                                            $backup_files = glob(__DIR__ . '/../../backups/db_backup_*.sql');
                                            foreach ($backup_files as $file) {
                                                echo '<option value="' . $file . '">' . basename($file) . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Le rollback restaurera la base de données à un état antérieur.
                                    </div>
                                    <button type="submit" name="rollback" class="btn btn-danger"
                                            onclick="return confirm('Êtes-vous sûr de vouloir effectuer un rollback ?')">
                                        <i class="fas fa-undo me-2"></i>Rollback
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logs de déploiement -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-terminal me-2"></i>Journal de Déploiement
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="log-container">
                                    <?php foreach($logs as $log_entry): ?>
                                    <div class="log-entry">
                                        <?php echo htmlspecialchars($log_entry); ?>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <?php if (empty($logs)): ?>
                                    <div class="text-muted">Aucun log de déploiement disponible.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>