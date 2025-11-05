<?php
class ConfigurationModel {
    private $conn;
    private $table = 'settings';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function getAllSettings() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY `group`, `key`";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getSetting($key) {
        $query = "SELECT value FROM " . $this->table . " WHERE `key` = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$key]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['value'] ?? null;
    }
    
    public function updateSetting($key, $value) {
        // Vérifier si le paramètre existe
        $query = "SELECT id FROM " . $this->table . " WHERE `key` = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$key]);
        
        if ($stmt->rowCount() > 0) {
            // Mettre à jour
            $query = "UPDATE " . $this->table . " SET value = ?, updated_at = NOW() WHERE `key` = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$value, $key]);
        } else {
            // Créer (pour les nouveaux paramètres)
            $query = "INSERT INTO " . $this->table . " (`key`, value, type, `group`) VALUES (?, ?, 'string', 'general')";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$key, $value]);
        }
    }
    
    public function getSettingGroups() {
        $query = "SELECT DISTINCT `group` FROM " . $this->table . " ORDER BY `group`";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public function generateConfigCache() {
        $settings = $this->getAllSettings();
        $config = [];
        
        foreach ($settings as $setting) {
            $value = $this->castValue($setting['value'], $setting['type']);
            $config[$setting['key']] = $value;
        }
        
        $cache_file = __DIR__ . '/../../cache/config_cache.php';
        $cache_content = "<?php\nreturn " . var_export($config, true) . ";\n?>";
        
        // Créer le dossier cache s'il n'existe pas
        if (!is_dir(dirname($cache_file))) {
            mkdir(dirname($cache_file), 0755, true);
        }
        
        return file_put_contents($cache_file, $cache_content);
    }
    
    public function resetToDefaults() {
        $defaults = $this->getDefaultSettings();
        
        foreach ($defaults as $setting) {
            $this->updateSetting($setting['key'], $setting['value']);
        }
        
        $this->generateConfigCache();
        return true;
    }
    
    public function exportSettings($groups = []) {
        $query = "SELECT `key`, value, type, `group`, description FROM " . $this->table;
        
        if (!empty($groups)) {
            $placeholders = str_repeat('?,', count($groups) - 1) . '?';
            $query .= " WHERE `group` IN ($placeholders)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute($groups);
        } else {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
        }
        
        $settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Formater pour l'export
        $export_data = [];
        foreach ($settings as $setting) {
            $export_data[$setting['key']] = [
                'value' => $this->castValue($setting['value'], $setting['type']),
                'type' => $setting['type'],
                'group' => $setting['group'],
                'description' => $setting['description']
            ];
        }
        
        return $export_data;
    }
    
    public function importSettings($settings) {
        foreach ($settings as $key => $data) {
            $value = is_array($data) ? ($data['value'] ?? $data) : $data;
            $this->updateSetting($key, $value);
        }
        
        $this->generateConfigCache();
        return true;
    }
    
    private function castValue($value, $type) {
        switch ($type) {
            case 'boolean':
                return (bool)$value;
            case 'integer':
                return (int)$value;
            case 'float':
                return (float)$value;
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }
    
    private function getDefaultSettings() {
        return [
            ['key' => 'site_name', 'value' => 'Mon E-commerce', 'type' => 'string', 'group' => 'general'],
            ['key' => 'site_email', 'value' => 'contact@ecommerce.fr', 'type' => 'string', 'group' => 'general'],
            ['key' => 'currency', 'value' => 'EUR', 'type' => 'string', 'group' => 'general'],
            ['key' => 'timezone', 'value' => 'Europe/Paris', 'type' => 'string', 'group' => 'general'],
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'group' => 'maintenance'],
            ['key' => 'cache_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'performance'],
            ['key' => 'debug_mode', 'value' => '0', 'type' => 'boolean', 'group' => 'development'],
            // Ajouter d'autres paramètres par défaut...
        ];
    }
}
?>