<?php
class MonitoringModel {
    private $conn;
    private $table_errors = 'error_logs';
    private $table_metrics = 'system_metrics';
    private $table_alerts = 'system_alerts';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function logError($level, $message, $file, $line, $trace = null, $context = null) {
        $query = "INSERT INTO " . $this->table_errors . " 
                  SET level=:level, message=:message, file=:file, line=:line, 
                      trace=:trace, context=:context, ip_address=:ip_address, user_agent=:user_agent";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":level", $level);
        $stmt->bindParam(":message", $message);
        $stmt->bindParam(":file", $file);
        $stmt->bindParam(":line", $line);
        $stmt->bindParam(":trace", $trace);
        $stmt->bindParam(":context", $context);
        $stmt->bindParam(":ip_address", $_SERVER['REMOTE_ADDR']);
        $stmt->bindParam(":user_agent", $_SERVER['HTTP_USER_AGENT']);
        
        $stmt->execute();
        
        // Vérifier si c'est une erreur critique
        if (in_array($level, ['ERROR', 'CRITICAL'])) {
            $this->createAlert('error', $message, $file . ':' . $line);
        }
        
        return $this->conn->lastInsertId();
    }
    
    public function getRecentErrorLogs($limit = 50) {
        $query = "SELECT * FROM " . $this->table_errors . " 
                  ORDER BY created_at DESC 
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getErrorDetails($error_id) {
        $query = "SELECT * FROM " . $this->table_errors . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$error_id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getSystemMetrics() {
        // Métriques système en temps réel
        $metrics = [];
        
        // Usage CPU (simulation - en production utiliser system calls)
        $load = sys_getloadavg();
        $metrics['cpu_usage'] = round($load[0] * 100 / 4, 2); // Supposant 4 cores
        
        // Mémoire
        $memory = $this->getMemoryUsage();
        $metrics['memory_usage'] = round(($memory['used'] / $memory['total']) * 100, 2);
        
        // Disk
        $disk = $this->getDiskUsage();
        $metrics['disk_usage'] = round(($disk['used'] / $disk['total']) * 100, 2);
        
        // Uptime
        $metrics['uptime'] = $this->getUptime();
        
        return $metrics;
    }
    
    public function saveSystemMetrics($metrics) {
        $query = "INSERT INTO " . $this->table_metrics . " 
                  SET cpu_usage=:cpu_usage, memory_usage=:memory_usage, 
                      disk_usage=:disk_usage, active_connections=:active_connections,
                      request_count=:request_count, created_at=NOW()";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":cpu_usage", $metrics['cpu_usage']);
        $stmt->bindParam(":memory_usage", $metrics['memory_usage']);
        $stmt->bindParam(":disk_usage", $metrics['disk_usage']);
        $stmt->bindParam(":active_connections", $metrics['active_connections']);
        $stmt->bindParam(":request_count", $metrics['request_count']);
        
        return $stmt->execute();
    }
    
    public function getHistoricalMetrics($hours = 24) {
        $query = "SELECT 
                    DATE_FORMAT(created_at, '%H:%i') as time,
                    AVG(cpu_usage) as cpu_usage,
                    AVG(memory_usage) as memory_usage,
                    AVG(disk_usage) as disk_usage,
                    AVG(active_connections) as active_connections
                  FROM " . $this->table_metrics . " 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? HOUR)
                  GROUP BY HOUR(created_at), MINUTE(created_at)
                  ORDER BY created_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$hours]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function createAlert($type, $message, $details = null) {
        $query = "INSERT INTO " . $this->table_alerts . " 
                  SET type=:type, message=:message, details=:details, is_resolved=0";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":type", $type);
        $stmt->bindParam(":message", $message);
        $stmt->bindParam(":details", $details);
        
        return $stmt->execute();
    }
    
    public function getCriticalAlerts() {
        $query = "SELECT * FROM " . $this->table_alerts . " 
                  WHERE is_resolved = 0 
                  ORDER BY created_at DESC 
                  LIMIT 10";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function resolveAlert($alert_id) {
        $query = "UPDATE " . $this->table_alerts . " 
                  SET is_resolved = 1, resolved_at = NOW() 
                  WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$alert_id]);
    }
    
    public function getUserActivity($hours = 24) {
        $query = "SELECT 
                    DATE_FORMAT(created_at, '%H:00') as hour,
                    COUNT(DISTINCT user_id) as active_users
                  FROM user_sessions 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? HOUR)
                  GROUP BY HOUR(created_at)
                  ORDER BY hour ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$hours]);
        
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Formater pour le graphique
        $activity = [];
        foreach ($result as $row) {
            $activity[$row['hour']] = (int)$row['active_users'];
        }
        
        return $activity;
    }
    
    public function cleanupOldData($days = 30) {
        $queries = [
            "DELETE FROM " . $this->table_errors . " WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)",
            "DELETE FROM " . $this->table_metrics . " WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)",
            "UPDATE " . $this->table_alerts . " SET is_resolved = 1 WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY) AND is_resolved = 0"
        ];
        
        foreach ($queries as $query) {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$days]);
        }
        
        return true;
    }
    
    private function getMemoryUsage() {
        if (function_exists('memory_get_usage')) {
            $memory_used = memory_get_usage(true);
            $memory_total = $this->getMemoryTotal();
            
            return [
                'used' => round($memory_used / 1024 / 1024, 2),
                'total' => $memory_total
            ];
        }
        
        return ['used' => 0, 'total' => 1];
    }
    
    private function getMemoryTotal() {
        // Mémoire totale du serveur (en MB)
        if (is_readable('/proc/meminfo')) {
            $meminfo = file_get_contents('/proc/meminfo');
            preg_match('/MemTotal:\s+(\d+)/', $meminfo, $matches);
            if (isset($matches[1])) {
                return round($matches[1] / 1024, 2);
            }
        }
        
        return 1024; // Valeur par défaut
    }
    
    private function getDiskUsage() {
        $disk_used = disk_total_space(__DIR__) - disk_free_space(__DIR__);
        $disk_total = disk_total_space(__DIR__);
        
        return [
            'used' => round($disk_used / 1024 / 1024 / 1024, 2),
            'total' => round($disk_total / 1024 / 1024 / 1024, 2)
        ];
    }
    
    private function getUptime() {
        if (is_readable('/proc/uptime')) {
            $uptime = file_get_contents('/proc/uptime');
            $uptime = floatval($uptime);
            
            $days = floor($uptime / 86400);
            $hours = floor(($uptime % 86400) / 3600);
            $minutes = floor(($uptime % 3600) / 60);
            
            return sprintf('%dj %dh %dm', $days, $hours, $minutes);
        }
        
        return 'N/A';
    }
}
?>