<?php
class AdvancedSearch {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function searchProducts($params) {
        $query = "SELECT p.*, c.name as category_name, 
                         COALESCE(AVG(r.rating), 0) as average_rating,
                         COUNT(r.id) as review_count
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN reviews r ON p.id = r.product_id AND r.is_approved = TRUE
                  WHERE p.is_active = 1";
        
        $conditions = [];
        $bindings = [];
        
        // Recherche texte
        if (!empty($params['q'])) {
            $conditions[] = "(p.name LIKE ? OR p.description LIKE ? OR p.short_description LIKE ?)";
            $searchTerm = "%{$params['q']}%";
            $bindings[] = $searchTerm;
            $bindings[] = $searchTerm;
            $bindings[] = $searchTerm;
        }
        
        // Filtre par catégorie
        if (!empty($params['category_id'])) {
            $conditions[] = "p.category_id = ?";
            $bindings[] = $params['category_id'];
        }
        
        // Filtre par prix
        if (!empty($params['min_price'])) {
            $conditions[] = "p.price >= ?";
            $bindings[] = $params['min_price'];
        }
        
        if (!empty($params['max_price'])) {
            $conditions[] = "p.price <= ?";
            $bindings[] = $params['max_price'];
        }
        
        // Filtre par marque
        if (!empty($params['brand'])) {
            $conditions[] = "p.brand = ?";
            $bindings[] = $params['brand'];
        }
        
        // Filtre par note
        if (!empty($params['min_rating'])) {
            $conditions[] = "(SELECT AVG(rating) FROM reviews WHERE product_id = p.id AND is_approved = TRUE) >= ?";
            $bindings[] = $params['min_rating'];
        }
        
        // Filtre en stock
        if (isset($params['in_stock']) && $params['in_stock']) {
            $conditions[] = "p.stock > 0";
        }
        
        if (count($conditions) > 0) {
            $query .= " AND " . implode(" AND ", $conditions);
        }
        
        $query .= " GROUP BY p.id";
        
        // Tri
        $orderBy = "p.created_at DESC";
        if (!empty($params['sort'])) {
            switch ($params['sort']) {
                case 'price_asc':
                    $orderBy = "p.price ASC";
                    break;
                case 'price_desc':
                    $orderBy = "p.price DESC";
                    break;
                case 'name_asc':
                    $orderBy = "p.name ASC";
                    break;
                case 'name_desc':
                    $orderBy = "p.name DESC";
                    break;
                case 'rating':
                    $orderBy = "average_rating DESC";
                    break;
                case 'popular':
                    $orderBy = "(SELECT COUNT(*) FROM order_items WHERE product_id = p.id) DESC";
                    break;
            }
        }
        $query .= " ORDER BY " . $orderBy;
        
        // Pagination
        $limit = $params['limit'] ?? 12;
        $page = $params['page'] ?? 1;
        $offset = ($page - 1) * $limit;
        $query .= " LIMIT ? OFFSET ?";
        $bindings[] = $limit;
        $bindings[] = $offset;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($bindings);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getSearchFilters($params = []) {
        $filters = [];
        
        // Marques
        $query = "SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand != '' AND is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $filters['brands'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Prix min/max
        $query = "SELECT MIN(price) as min_price, MAX(price) as max_price FROM products WHERE is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $filters['price_range'] = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $filters;
    }
    
    public function getSearchSuggestions($query, $limit = 5) {
        $sql = "SELECT p.id, p.name, p.image, p.price 
                FROM products p 
                WHERE p.name LIKE ? AND p.is_active = 1 
                ORDER BY 
                    CASE 
                        WHEN p.name LIKE ? THEN 1 
                        WHEN p.name LIKE ? THEN 2 
                        ELSE 3 
                    END,
                    p.name
                LIMIT ?";
        
        $searchTerm = "$query%";
        $searchTerm2 = "%$query%";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm2, $limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
