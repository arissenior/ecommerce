<?php
class PerformanceModel {
    private $conn;
    private $table_queries = 'query_performance';
    private $table_metrics = 'performance_metrics';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function logQuery($query, $execution_time, $rows_affected = null) {
        $fingerprint = $this->getQueryFingerprint($query);
        
        $query_log = "INSERT INTO " . $this->table_queries . " 
                      SET query=:query, fingerprint=:fingerprint, execution_time=:execution_time,
                          rows_affected=:rows_affected, created_at=NOW()";
        
        $stmt = $this->conn->prepare($query_log);
        
        $stmt->bindParam(":query", $query);
        $stmt->bindParam(":fingerprint", $fingerprint);
        $stmt->bindParam(":execution_time", $execution_time);
        $stmt->bindParam(":rows_affected", $rows_affected);
        
        $stmt->execute();
        
        // Mettre à jour les statistiques de performance
        $this->updateQueryStats($fingerprint, $execution_time);
        
        return $this->conn->lastInsertId();
    }
    
    public function getSlowQueries($threshold = 500) {
        $query = "SELECT 
                    fingerprint,
                    query,
                    AVG(execution_time) as avg_time,
                    MAX(execution_time) as max_time,
                    COUNT(*) as occurrences,
                    MAX(created_at) as last_executed
                  FROM " . $this->table_queries . " 
                  WHERE execution_time > ?
                  GROUP BY fingerprint, query
                  HAVING AVG(execution_time) > ?
                  ORDER BY avg_time DESC
                  LIMIT 20";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$threshold, $threshold]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPerformanceMetrics($hours = 24) {
        $query = "SELECT 
                    DATE_FORMAT(created_at, '%H:%i') as time,
                    AVG(execution_time) as avg_time,
                    MAX(execution_time) as max_time,
                    COUNT(*) as query_count,
                    memory_used
                  FROM " . $this->table_queries . " q
                  LEFT JOIN " . $this->table_metrics . " m ON DATE(q.created_at) = DATE(m.created_at)
                  WHERE q.created_at >= DATE_SUB(NOW(), INTERVAL ? HOUR)
                  GROUP BY HOUR(q.created_at), MINUTE(q.created_at), m.memory_used
                  ORDER BY q.created_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$hours]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getQueryPerformanceStats() {
        $query = "SELECT 
                    COUNT(*) as total_queries,
                    AVG(execution_time) as avg_execution_time,
                    MAX(execution_time) as max_execution_time,
                    SUM(execution_time) as total_execution_time
                  FROM " . $this->table_queries . " 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function optimizeSlowQueries() {
        $slow_queries = $this->getSlowQueries(1000);
        $optimizations = [];
        
        foreach ($slow_queries as $query_data) {
            $optimization = $this->analyzeQuery($query_data['query']);
            if ($optimization) {
                $optimizations[] = $optimization;
            }
        }
        
        return $optimizations;
    }
    
    public function savePerformanceMetrics($metrics) {
        $query = "INSERT INTO " . $this->table_metrics . " 
                  SET memory_used=:memory_used, peak_memory=:peak_memory,
                      included_files=:included_files, execution_time=:execution_time,
                      created_at=NOW()";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":memory_used", $metrics['memory_used']);
        $stmt->bindParam(":peak_memory", $metrics['peak_memory']);
        $stmt->bindParam(":included_files", $metrics['included_files']);
        $stmt->bindParam(":execution_time", $metrics['execution_time']);
        
        return $stmt->execute();
    }
    
    private function getQueryFingerprint($query) {
        // Simplifier la requête pour le fingerprint
        $fingerprint = preg_replace('/\s+/', ' ', $query);
        $fingerprint = preg_replace('/\d+/', '?', $fingerprint);
        $fingerprint = preg_replace('/\'(?:[^\'\\\\]|\\\\.)*\'/', '?', $fingerprint);
        $fingerprint = preg_replace('/"(?:[^"\\\\]|\\\\.)*"/', '?', $fingerprint);
        
        return md5($fingerprint);
    }
    
    private function updateQueryStats($fingerprint, $execution_time) {
        $query = "INSERT INTO query_stats 
                  SET fingerprint=:fingerprint, execution_count=1, total_time=:time,
                      avg_time=:time, min_time=:time, max_time=:time,
                      last_executed=NOW()
                  ON DUPLICATE KEY UPDATE 
                      execution_count=execution_count+1,
                      total_time=total_time+VALUES(total_time),
                      avg_time=total_time/execution_count,
                      min_time=LEAST(min_time, VALUES(min_time)),
                      max_time=GREATEST(max_time, VALUES(max_time)),
                      last_executed=VALUES(last_executed)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":fingerprint", $fingerprint);
        $stmt->bindParam(":time", $execution_time);
        
        return $stmt->execute();
    }
    
    private function analyzeQuery($query) {
        $analysis = [];
        
        // Détecter les SELECT sans WHERE
        if (preg_match('/^SELECT\s+.*\s+FROM\s+\w+\s*((?!WHERE).)*$/i', $query)) {
            $analysis['issue'] = 'SELECT sans clause WHERE';
            $analysis['recommendation'] = 'Ajouter une clause WHERE pour limiter les résultats';
            $analysis['severity'] = 'warning';
        }
        
        // Détecter les OR dans WHERE
        if (preg_match('/WHERE.*\s+OR\s+/i', $query)) {
            $analysis['issue'] = 'Utilisation de OR dans WHERE';
            $analysis['recommendation'] = 'Remplacer par UNION ou réécrire la condition';
            $analysis['severity'] = 'info';
        }
        
        // Détecter les LIKE avec leading wildcard
        if (preg_match('/LIKE\s+[\'"]%[^\'"]/i', $query)) {
            $analysis['issue'] = 'LIKE avec wildcard en début';
            $analysis['recommendation'] = 'Éviter les wildcards en début de pattern';
            $analysis['severity'] = 'warning';
        }
        
        return empty($analysis) ? null : $analysis;
    }
}
?>