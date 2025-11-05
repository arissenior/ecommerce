<?php
class RecommendationEngine {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function getRecommendationsForUser($user_id, $limit = 8) {
        $recommendations = [];
        
        // Basé sur l'historique d'achat
        $purchaseBased = $this->getPurchaseBasedRecommendations($user_id, $limit);
        $recommendations = array_merge($recommendations, $purchaseBased);
        
        // Basé sur les produits consultés
        $viewBased = $this->getViewBasedRecommendations($user_id, $limit);
        $recommendations = array_merge($recommendations, $viewBased);
        
        // Produits populaires si pas assez de recommandations
        if (count($recommendations) < $limit) {
            $popular = $this->getPopularProducts($limit - count($recommendations));
            $recommendations = array_merge($recommendations, $popular);
        }
        
        // Éliminer les doublons
        $seen = [];
        $uniqueRecommendations = [];
        
        foreach ($recommendations as $product) {
            if (!in_array($product['id'], $seen)) {
                $seen[] = $product['id'];
                $uniqueRecommendations[] = $product;
            }
        }
        
        return array_slice($uniqueRecommendations, 0, $limit);
    }
    
    private function getPurchaseBasedRecommendations($user_id, $limit) {
        $query = "SELECT DISTINCT p2.* 
                  FROM orders o 
                  JOIN order_items oi ON o.id = oi.order_id 
                  JOIN products p1 ON oi.product_id = p1.id 
                  JOIN products p2 ON p1.category_id = p2.category_id AND p2.id != p1.id 
                  WHERE o.user_id = ? AND p2.is_active = 1 AND p2.stock > 0 
                  ORDER BY (SELECT COUNT(*) FROM order_items WHERE product_id = p2.id) DESC 
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function getViewBasedRecommendations($user_id, $limit) {
        $query = "SELECT DISTINCT p2.* 
                  FROM user_views uv 
                  JOIN products p1 ON uv.product_id = p1.id 
                  JOIN products p2 ON p1.category_id = p2.category_id AND p2.id != p1.id 
                  WHERE uv.user_id = ? AND p2.is_active = 1 AND p2.stock > 0 
                  ORDER BY p2.view_count DESC 
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function getPopularProducts($limit) {
        $query = "SELECT p.* 
                  FROM products p 
                  WHERE p.is_active = 1 AND p.stock > 0 
                  ORDER BY p.view_count DESC, (SELECT COUNT(*) FROM order_items WHERE product_id = p.id) DESC 
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getFrequentlyBoughtTogether($product_id, $limit = 4) {
        $query = "SELECT p.*, COUNT(*) as frequency 
                  FROM order_items oi1 
                  JOIN order_items oi2 ON oi1.order_id = oi2.order_id AND oi1.product_id != oi2.product_id 
                  JOIN products p ON oi2.product_id = p.id 
                  WHERE oi1.product_id = ? AND p.is_active = 1 AND p.stock > 0 
                  GROUP BY p.id 
                  ORDER BY frequency DESC 
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$product_id, $limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
