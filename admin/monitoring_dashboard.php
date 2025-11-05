<?php
require_once '../includes/config/database.php';
require_once '../includes/functions/auth.php';
require_once '../includes/functions/helpers.php';
require_once '../src/models/MonitoringModel.php';
require_once '../src/models/PerformanceModel.php';

redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

$monitoringModel = new MonitoringModel($db);
$performanceModel = new PerformanceModel($db);

// Métriques en temps réel
$systemMetrics = $monitoringModel->getSystemMetrics();
$performanceMetrics = $performanceModel->getPerformanceMetrics();
$errorLogs = $monitoringModel->getRecentErrorLogs(10);
$slowQueries = $performanceModel->getSlowQueries();
$userActivity = $monitoringModel->getUserActivity(24); // 24 heures

// Alertes critiques
$criticalAlerts = $monitoringModel->getCriticalAlerts();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring & Observabilité - Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/ecommerce/assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
</head>
<body>
    <?php include '../includes/templates/admin_header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/templates/admin_sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="fas fa-heartbeat text-danger me-2"></i>
                        Monitoring & Observabilité
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="refreshMetrics()">
                                <i class="fas fa-sync-alt"></i> Actualiser
                            </button>
                            <button class="btn btn-sm btn-outline-primary" onclick="exportMetrics()">
                                <i class="fas fa-download"></i> Exporter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Alertes critiques -->
                <?php if (count($criticalAlerts) > 0): ?>
                <div class="alert alert-danger">
                    <h5><i class="fas fa-exclamation-triangle"></i> Alertes Critiques</h5>
                    <ul class="mb-0">
                        <?php foreach($criticalAlerts as $alert): ?>
                        <li><?php echo $alert['message']; ?> - <small><?php echo $alert['created_at']; ?></small></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Métriques système en temps réel -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            CPU Usage</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="cpuUsage">
                                            <?php echo $systemMetrics['cpu_usage'] ?? 'N/A'; ?>%
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-microchip fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Memory Usage</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="memoryUsage">
                                            <?php echo $systemMetrics['memory_usage'] ?? 'N/A'; ?>%
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-memory fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Disk Usage</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="diskUsage">
                                            <?php echo $systemMetrics['disk_usage'] ?? 'N/A'; ?>%
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-hdd fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Uptime</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="uptime">
                                            <?php echo $systemMetrics['uptime'] ?? 'N/A'; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphiques de performance -->
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Performance des Requêtes</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="queryPerformanceChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Utilisation Mémoire</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="memoryUsageChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logs d'erreurs récents -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-danger">Erreurs Récentes</h6>
                                <span class="badge bg-danger"><?php echo count($errorLogs); ?> erreurs</span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th>Message</th>
                                                <th>Fichier</th>
                                                <th>Ligne</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($errorLogs as $error): ?>
                                            <tr class="<?php echo $error['level'] === 'ERROR' ? 'table-danger' : 'table-warning'; ?>">
                                                <td><?php echo date('H:i:s', strtotime($error['created_at'])); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $error['level'] === 'ERROR' ? 'danger' : 'warning'; ?>">
                                                        <?php echo $error['level']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small><?php echo substr($error['message'], 0, 100); ?>...</small>
                                                </td>
                                                <td>
                                                    <small><?php echo basename($error['file']); ?></small>
                                                </td>
                                                <td><?php echo $error['line']; ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" 
                                                            onclick="showErrorDetails(<?php echo $error['id']; ?>)">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Requêtes lentes -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-warning">Requêtes SQL Lentes</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Requête</th>
                                                <th>Temps (ms)</th>
                                                <th>Occurrences</th>
                                                <th>Dernière exécution</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($slowQueries as $query): ?>
                                            <tr>
                                                <td>
                                                    <code class="small"><?php echo substr($query['query'], 0, 100); ?>...</code>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $query['execution_time'] > 1000 ? 'danger' : ($query['execution_time'] > 500 ? 'warning' : 'success'); ?>">
                                                        <?php echo number_format($query['execution_time'], 2); ?>ms
                                                    </span>
                                                </td>
                                                <td><?php echo $query['occurrences']; ?></td>
                                                <td><?php echo date('H:i:s', strtotime($query['last_executed'])); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activité utilisateur -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-info">Activité Utilisateur (24h)</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="userActivityChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal pour les détails d'erreur -->
    <div class="modal fade" id="errorDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détails de l'erreur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="errorDetailsContent">
                    <!-- Contenu chargé dynamiquement -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Graphique de performance des requêtes
        const queryCtx = document.getElementById('queryPerformanceChart').getContext('2d');
        const queryChart = new Chart(queryCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($performanceMetrics, 'time')); ?>,
                datasets: [{
                    label: 'Temps moyen (ms)',
                    data: <?php echo json_encode(array_column($performanceMetrics, 'avg_time')); ?>,
                    borderColor: 'rgb(78, 115, 223)',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Millisecondes'
                        }
                    }
                }
            }
        });

        // Graphique d'utilisation mémoire
        const memoryCtx = document.getElementById('memoryUsageChart').getContext('2d');
        const memoryChart = new Chart(memoryCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($performanceMetrics, 'time')); ?>,
                datasets: [{
                    label: 'Mémoire (MB)',
                    data: <?php echo json_encode(array_column($performanceMetrics, 'memory_used')); ?>,
                    borderColor: 'rgb(28, 200, 138)',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Mégaoctets'
                        }
                    }
                }
            }
        });

        // Graphique d'activité utilisateur
        const activityCtx = document.getElementById('userActivityChart').getContext('2d');
        const activityChart = new Chart(activityCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($userActivity)); ?>,
                datasets: [{
                    label: 'Utilisateurs actifs',
                    data: <?php echo json_encode(array_values($userActivity)); ?>,
                    backgroundColor: 'rgba(54, 185, 204, 0.8)',
                    borderColor: 'rgb(54, 185, 204)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Utilisateurs'
                        }
                    }
                }
            }
        });

        // Actualiser les métriques
        function refreshMetrics() {
            fetch('/ecommerce/admin/api/monitoring.php?action=refresh_metrics')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        }

        // Exporter les métriques
        function exportMetrics() {
            window.open('/ecommerce/admin/api/monitoring.php?action=export_metrics', '_blank');
        }

        // Afficher les détails d'une erreur
        function showErrorDetails(errorId) {
            fetch(`/ecommerce/admin/api/monitoring.php?action=get_error_details&id=${errorId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('errorDetailsContent').innerHTML = `
                            <div class="mb-3">
                                <strong>Message:</strong>
                                <pre class="bg-light p-3 mt-2">${data.error.message}</pre>
                            </div>
                            <div class="mb-3">
                                <strong>Fichier:</strong>
                                <code>${data.error.file}:${data.error.line}</code>
                            </div>
                            <div class="mb-3">
                                <strong>Trace:</strong>
                                <pre class="bg-light p-3 mt-2">${data.error.trace}</pre>
                            </div>
                            <div class="mb-3">
                                <strong>Contexte:</strong>
                                <pre class="bg-light p-3 mt-2">${JSON.stringify(data.error.context, null, 2)}</pre>
                            </div>
                        `;
                        new bootstrap.Modal(document.getElementById('errorDetailsModal')).show();
                    }
                });
        }

        // Mise à jour en temps réel des métriques système
        function updateRealtimeMetrics() {
            fetch('/ecommerce/admin/api/monitoring.php?action=realtime_metrics')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('cpuUsage').textContent = data.metrics.cpu_usage + '%';
                        document.getElementById('memoryUsage').textContent = data.metrics.memory_usage + '%';
                        document.getElementById('diskUsage').textContent = data.metrics.disk_usage + '%';
                        document.getElementById('uptime').textContent = data.metrics.uptime;
                    }
                });
        }

        // Mettre à jour toutes les 30 secondes
        setInterval(updateRealtimeMetrics, 30000);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>