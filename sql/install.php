<?php
/**
 * Script d'installation de la base de données e-commerce
 * Exécute tous les fichiers SQL dans le bon ordre
 */

class DatabaseInstaller {
    private $pdo;
    private $dbname = 'ecommerce';
    
    public function __construct($host, $username, $password) {
        try {
            // Connexion sans base de données spécifique
            $this->pdo = new PDO("mysql:host=$host", $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            echo "✅ Connexion au serveur MySQL réussie\n";
        } catch (PDOException $e) {
            die("❌ Erreur de connexion : " . $e->getMessage() . "\n");
        }
    }
    
    public function install() {
        $this->createDatabase();
        $this->runSQLFile('sql/database.sql');
        $this->runMigrations();
        $this->runSeeds();
        $this->finalize();
    }
    
    private function createDatabase() {
        try {
            $this->pdo->exec("CREATE DATABASE IF NOT EXISTS $this->dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->pdo->exec("USE $this->dbname");
            echo "✅ Base de données '$this->dbname' créée ou déjà existante\n";
        } catch (PDOException $e) {
            die("❌ Erreur lors de la création de la base : " . $e->getMessage() . "\n");
        }
    }
    
    private function runSQLFile($filename) {
        if (!file_exists($filename)) {
            echo "❌ Fichier $filename non trouvé\n";
            return;
        }
        
        $sql = file_get_contents($filename);
        if ($sql === false) {
            echo "❌ Impossible de lire le fichier $filename\n";
            return;
        }
        
        try {
            $this->pdo->exec($sql);
            echo "✅ Fichier $filename exécuté avec succès\n";
        } catch (PDOException $e) {
            echo "❌ Erreur lors de l'exécution de $filename : " . $e->getMessage() . "\n";
        }
    }
    
    private function runMigrations() {
        $migrations = glob('sql/migrations/*.sql');
        sort($migrations);
        
        foreach ($migrations as $migration) {
            $this->runSQLFile($migration);
        }
        
        echo "✅ Toutes les migrations exécutées\n";
    }
    
    private function runSeeds() {
        $seeds = glob('sql/seeds/*.sql');
        sort($seeds);
        
        foreach ($seeds as $seed) {
            $this->runSQLFile($seed);
        }
        
        echo "✅ Toutes les données de test insérées\n";
    }
    
    private function finalize() {
        // Créer un fichier de configuration
        $config = [
            'installed' => true,
            'install_date' => date('Y-m-d H:i:s'),
            'version' => '1.0.0'
        ];
        
        file_put_contents('sql/installed.json', json_encode($config, JSON_PRETTY_PRINT));
        
        echo "\n🎉 Installation terminée avec succès !\n";
        echo "📊 Base de données : $this->dbname\n";
        echo "📅 Date d'installation : " . date('Y-m-d H:i:s') . "\n";
        echo "🔗 Vous pouvez maintenant accéder à votre site e-commerce\n";
    }
}

// Exécution de l'installation
if (php_sapi_name() === 'cli') {
    echo "🚀 Démarrage de l'installation de la base de données e-commerce...\n\n";
    
    // Configuration (à adapter)
    $host = 'localhost';
    $username = 'root';
    $password = '';
    
    $installer = new DatabaseInstaller($host, $username, $password);
    $installer->install();
} else {
    echo "❌ Ce script doit être exécuté en ligne de commande\n";
}
?>
