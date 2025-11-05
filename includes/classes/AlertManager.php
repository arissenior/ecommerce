<?php
class AlertManager {
    private $conn;
    private $monitoringModel;
    
    public function __construct($db) {
        $this->conn = $db;
        $this->monitoringModel = new MonitoringModel($db);
    }
    
    public function checkSystemAlerts() {
        $alerts = [];
        
        // Vérifier l'usage CPU
        $cpu_usage = $this->getCPUUsage();
        if ($cpu_usage > 90) {
            $alerts[] = $this->createAlert(
                'high_cpu', 
                "Usage CPU élevé: {$cpu_usage}%", 
                'critical',
                "L'usage CPU dépasse 90%, risque de ralentissement"
            );
        }
        
        // Vérifier la mémoire
        $memory_usage = $this->getMemoryUsage();
        if ($memory_usage > 85) {
            $alerts[] = $this->createAlert(
                'high_memory',
                "Usage mémoire élevé: {$memory_usage}%",
                'critical',
                "L'usage mémoire dépasse 85%, risque de crash"
            );
        }
        
        // Vérifier le disk
        $disk_usage = $this->getDiskUsage();
        if ($disk_usage > 90) {
            $alerts[] = $this->createAlert(
                'high_disk',
                "Usage disque élevé: {$disk_usage}%",
                'critical',
                "L'usage disque dépasse 90%, risque de saturation"
            );
        }
        
        // Vérifier les erreurs récentes
        $recent_errors = $this->monitoringModel->getRecentErrorLogs(10);
        $error_count = count(array_filter($recent_errors, function($error) {
            return $error['level'] === 'ERROR' && 
                   strtotime($error['created_at']) > time() - 300; // 5 minutes
        }));
        
        if ($error_count > 10) {
            $alerts[] = $this->createAlert(
                'high_errors',
                "Taux d'erreurs élevé: {$error_count} erreurs en 5 minutes",
                'warning',
                "Augmentation anormale du taux d'erreurs"
            );
        }
        
        // Vérifier les performances
        $performance_stats = $this->getPerformanceStats();
        if ($performance_stats['avg_response_time'] > 2000) { // 2 secondes
            $alerts[] = $this->createAlert(
                'slow_performance',
                "Temps de réponse élevé: {$performance_stats['avg_response_time']}ms",
                'warning',
                "Dégradation des performances détectée"
            );
        }
        
        return $alerts;
    }
    
    public function checkBusinessAlerts() {
        $alerts = [];
        
        // Vérifier le stock
        $low_stock_products = $this->getLowStockProducts();
        if (count($low_stock_products) > 0) {
            $product_names = array_slice(array_column($low_stock_products, 'name'), 0, 3);
            $alerts[] = $this->createAlert(
                'low_stock',
                count($low_stock_products) . " produits en stock faible",
                'warning',
                "Produits concernés: " . implode(', ', $product_names) . "..."
            );
        }
        
        // Vérifier les commandes en attente
        $pending_orders = $this->getPendingOrdersCount();
        if ($pending_orders > 20) {
            $alerts[] = $this->createAlert(
                'pending_orders',
                "{$pending_orders} commandes en attente de traitement",
                'info',
                "Augmentation du temps de traitement des commandes"
            );
        }
        
        // Vérifier l'activité anormale
        $abnormal_activity = $this->checkAbnormalActivity();
        if ($abnormal_activity) {
            $alerts[] = $this->createAlert(
                'suspicious_activity',
                "Activité utilisateur anormale détectée",
                'security',
                "Pattern d'activité suspect nécessitant investigation"
            );
        }
        
        return $alerts;
    }
    
    public function sendAlertNotifications($alerts) {
        foreach ($alerts as $alert) {
            // Envoyer par email pour les alertes critiques
            if ($alert['severity'] === 'critical') {
                $this->sendEmailAlert($alert);
            }
            
            // Notification dans l'interface admin
            $this->monitoringModel->createAlert(
                $alert['type'],
                $alert['message'],
                $alert['details']
            );
            
            // Log dans le système
            error_log("ALERT: {$alert['type']} - {$alert['message']}");
        }
    }
    
    public function getAlertSummary() {
        $query = "SELECT 
                    severity,
                    COUNT(*) as count,
                    SUM(CASE WHEN is_resolved = 0 THEN 1 ELSE 0 END) as unresolved
                  FROM system_alerts 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                  GROUP BY severity";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function createAlert($type, $message, $severity, $details = null) {
        return [
            'type' => $type,
            'message' => $message,
            'severity' => $severity,
            'details' => $details,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    private function getCPUUsage() {
        $load = sys_getloadavg();
        return round($load[0] * 100 / 4, 2); // Supposant 4 cores
    }
    
    private function getMemoryUsage() {
        $memory = $this->monitoringModel->getSystemMetrics();
        return $memory['memory_usage'] ?? 0;
    }
    
    private function getDiskUsage() {
        $disk = $this->monitoringModel->getSystemMetrics();
        return $disk['disk_usage'] ?? 0;
    }
    
    private function getPerformanceStats() {
        // Simuler les stats de performance
        return [
            'avg_response_time' => rand(100, 3000),
            'requests_per_minute' => rand(50, 500),
            'error_rate' => rand(0, 5) / 100
        ];
    }
    
    private function getLowStockProducts() {
        $query = "SELECT name, stock FROM products WHERE stock <= low_stock_threshold AND stock > 0";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function getPendingOrdersCount() {
        $query = "SELECT COUNT(*) as count FROM orders WHERE status = 'en_attente'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }
    
    private function checkAbnormalActivity() {
        // Vérifier les tentatives de connexion échouées
        $query = "SELECT COUNT(*) as failed_logins 
                  FROM auth_logs 
                  WHERE action = 'login_failed' AND created_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return ($result['failed_logins'] ?? 0) > 10;
    }
    
    private function sendEmailAlert($alert) {
        $to = 'admin@ecommerce.fr';
        $subject = "[ALERTE {$alert['severity']}] {$alert['type']}";
        $message = "
            Alerte système détectée:
            
            Type: {$alert['type']}
            Message: {$alert['message']}
            Détails: {$alert['details']}
            Date: {$alert['timestamp']}
            
            Veuillez vérifier le tableau de bord d'administration.
        ";
        
        $headers = "From: monitoring@ecommerce.fr\r\n";
        $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
        
        // En production, décommentez:
        // mail($to, $subject, $message, $headers);
        
        // Pour le moment, on log juste
        error_log("EMAIL ALERT: {$subject} - {$message}");
    }
}
?>