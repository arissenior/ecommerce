<?php
header('Content-Type: application/json');
require_once '../../includes/config/database.php';
require_once '../../includes/functions/auth.php';
require_once '../../src/models/MonitoringModel.php';
require_once '../../src/models/PerformanceModel.php';
require_once '../../src/models/AlertManager.php';

// Vérifier les droits admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

$monitoringModel = new MonitoringModel($db);
$performanceModel = new PerformanceModel($db);
$alertManager = new AlertManager($db);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'realtime_metrics':
        $metrics = $monitoringModel->getSystemMetrics();
        echo json_encode(['success' => true, 'metrics' => $metrics]);
        break;
        
    case 'refresh_metrics':
        // Sauvegarder les métriques actuelles
        $metrics = $monitoringModel->getSystemMetrics();
        $metrics['active_connections'] = rand(5, 50); // Simulation
        $metrics['request_count'] = rand(100, 1000); // Simulation
        
        $monitoringModel->saveSystemMetrics($metrics);
        echo json_encode(['success' => true]);
        break;
        
    case 'get_error_details':
        $error_id = $_GET['id'] ?? 0;
        $error = $monitoringModel->getErrorDetails($error_id);
        echo json_encode(['success' => true, 'error' => $error]);
        break;
        
    case 'export_metrics':
        $hours = $_GET['hours'] ?? 24;
        $metrics = $monitoringModel->getHistoricalMetrics($hours);
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="metrics_export_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Heure', 'CPU (%)', 'Mémoire (%)', 'Disque (%)', 'Connexions']);
        
        foreach ($metrics as $metric) {
            fputcsv($output, [
                $metric['time'],
                $metric['cpu_usage'],
                $metric['memory_usage'],
                $metric['disk_usage'],
                $metric['active_connections']
            ]);
        }
        
        fclose($output);
        exit;
        
    case 'check_alerts':
        $system_alerts = $alertManager->checkSystemAlerts();
        $business_alerts = $alertManager->checkBusinessAlerts();
        $all_alerts = array_merge($system_alerts, $business_alerts);
        
        $alertManager->sendAlertNotifications($all_alerts);
        
        echo json_encode([
            'success' => true,
            'alerts' => $all_alerts,
            'summary' => $alertManager->getAlertSummary()
        ]);
        break;
        
    case 'resolve_alert':
        $alert_id = $_POST['alert_id'] ?? 0;
        $success = $monitoringModel->resolveAlert($alert_id);
        echo json_encode(['success' => $success]);
        break;
        
    case 'cleanup_data':
        $days = $_POST['days'] ?? 30;
        $success = $monitoringModel->cleanupOldData($days);
        echo json_encode(['success' => $success, 'message' => "Données nettoyées (> {$days} jours)"]);
        break;
        
    case 'performance_analysis':
        $analysis = $performanceModel->optimizeSlowQueries();
        echo json_encode(['success' => true, 'optimizations' => $analysis]);
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
        break;
}
?>