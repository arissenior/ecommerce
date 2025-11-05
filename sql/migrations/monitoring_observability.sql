-- Migration 008 : Système de monitoring et d'observabilité
-- Date: 2024-03-20

-- Table des logs d'erreurs
CREATE TABLE IF NOT EXISTS error_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    level ENUM('DEBUG', 'INFO', 'WARNING', 'ERROR', 'CRITICAL') NOT NULL DEFAULT 'ERROR',
    message TEXT NOT NULL,
    file VARCHAR(500),
    line INT,
    trace TEXT,
    context JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_level (level),
    INDEX idx_created_at (created_at),
    INDEX idx_file (file(100))
);

-- Table des métriques système
CREATE TABLE IF NOT EXISTS system_metrics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cpu_usage DECIMAL(5,2),
    memory_usage DECIMAL(5,2),
    disk_usage DECIMAL(5,2),
    active_connections INT,
    request_count INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at)
);

-- Table des performances des requêtes
CREATE TABLE IF NOT EXISTS query_performance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    query TEXT NOT NULL,
    fingerprint VARCHAR(32),
    execution_time DECIMAL(10,4),
    rows_affected INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_fingerprint (fingerprint),
    INDEX idx_execution_time (execution_time),
    INDEX idx_created_at (created_at)
);

-- Table des statistiques des requêtes
CREATE TABLE IF NOT EXISTS query_stats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fingerprint VARCHAR(32) UNIQUE,
    query TEXT,
    execution_count INT DEFAULT 0,
    total_time DECIMAL(12,4) DEFAULT 0,
    avg_time DECIMAL(10,4) DEFAULT 0,
    min_time DECIMAL(10,4) DEFAULT 0,
    max_time DECIMAL(10,4) DEFAULT 0,
    last_executed TIMESTAMP,
    INDEX idx_avg_time (avg_time),
    INDEX idx_execution_count (execution_count)
);

-- Table des alertes système
CREATE TABLE IF NOT EXISTS system_alerts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    details TEXT,
    severity ENUM('info', 'warning', 'critical', 'security') DEFAULT 'info',
    is_resolved BOOLEAN DEFAULT FALSE,
    resolved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_type (type),
    INDEX idx_severity (severity),
    INDEX idx_is_resolved (is_resolved),
    INDEX idx_created_at (created_at)
);

-- Table des sessions utilisateur (pour le monitoring)
CREATE TABLE IF NOT EXISTS user_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    session_id VARCHAR(128) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    page_views INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_last_activity (last_activity),
    INDEX idx_session_id (session_id)
);

-- Table des logs d'authentification
CREATE TABLE IF NOT EXISTS auth_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    action ENUM('login_success', 'login_failed', 'logout', 'password_change', 'password_reset') NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_action (action),
    INDEX idx_created_at (created_at),
    INDEX idx_user_id (user_id)
);

-- Table des performances d'application
CREATE TABLE IF NOT EXISTS performance_metrics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    memory_used INT,
    peak_memory INT,
    included_files INT,
    execution_time DECIMAL(10,4),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at)
);

-- Paramètres de configuration avancés
INSERT INTO settings (`key`, `value`, `type`, `group`, `description`) VALUES 
('monitoring_enabled', '1', 'boolean', 'monitoring', 'Activer le monitoring système'),
('error_logging', '1', 'boolean', 'monitoring', 'Logger les erreurs PHP'),
('query_logging', '1', 'boolean', 'monitoring', 'Logger les performances des requêtes'),
('slow_query_threshold', '500', 'integer', 'performance', 'Seuil pour les requêtes lentes (ms)'),
('alert_cpu_threshold', '90', 'integer', 'monitoring', 'Seuil d''alerte CPU (%)'),
('alert_memory_threshold', '85', 'integer', 'monitoring', 'Seuil d''alerte mémoire (%)'),
('alert_disk_threshold', '90', 'integer', 'monitoring', 'Seuil d''alerte disque (%)'),
('data_retention_days', '30', 'integer', 'monitoring', 'Durée de rétention des logs (jours)'),
('performance_monitoring', '1', 'boolean', 'performance', 'Surveillance des performances'),
('security_monitoring', '1', 'boolean', 'security', 'Surveillance de sécurité');

-- Vue pour le monitoring des performances
CREATE VIEW performance_overview AS
SELECT 
    DATE(created_at) as date,
    HOUR(created_at) as hour,
    COUNT(*) as request_count,
    AVG(execution_time) as avg_response_time,
    MAX(execution_time) as max_response_time,
    AVG(memory_used) as avg_memory,
    COUNT(DISTINCT fingerprint) as unique_queries
FROM query_performance 
GROUP BY DATE(created_at), HOUR(created_at);

-- Déclencheur pour nettoyer les anciennes données
DELIMITER //

CREATE TRIGGER cleanup_old_monitoring_data
AFTER INSERT ON system_metrics
FOR EACH ROW
BEGIN
    -- Supprimer les métriques de plus de 30 jours
    DELETE FROM system_metrics WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
    DELETE FROM query_performance WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
    DELETE FROM error_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
    DELETE FROM user_sessions WHERE last_activity < DATE_SUB(NOW(), INTERVAL 7 DAY);
END//

DELIMITER ;

SELECT 'Migration 008 appliquée - Système de monitoring et d''observabilité installé' as status;