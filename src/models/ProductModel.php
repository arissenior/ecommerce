<?php
class ProductModel {
    private $conn;
    private $table = 'products';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function getAllProducts() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.is_active = 1 
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getFeaturedProducts() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.is_active = 1 
                  ORDER BY p.created_at DESC 
                  LIMIT 6";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProductById($id) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.id = ? AND p.is_active = 1 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function searchProducts($keywords) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE (p.name LIKE ? OR p.description LIKE ?) AND p.is_active = 1 
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        $keywords = "%{$keywords}%";
        $stmt->execute([$keywords, $keywords]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProductsByCategory($category_id) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.category_id = ? AND p.is_active = 1 
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$category_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getRelatedProducts($product_id, $category_id, $limit = 4) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1 
                  ORDER BY RAND() 
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$category_id, $product_id, $limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function createProduct($data) {
        $query = "INSERT INTO " . $this->table . " 
                  SET name=:name, description=:description, price=:price, 
                      image=:image, category_id=:category_id, stock=:stock, is_active=:is_active";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":name", $data['name']);
        $stmt->bindParam(":description", $data['description']);
        $stmt->bindParam(":price", $data['price']);
        $stmt->bindParam(":image", $data['image']);
        $stmt->bindParam(":category_id", $data['category_id']);
        $stmt->bindParam(":stock", $data['stock']);
        $stmt->bindParam(":is_active", $data['is_active']);
        
        return $stmt->execute();
    }
    
    public function updateProduct($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET name=:name, description=:description, price=:price, 
                      image=:image, category_id=:category_id, stock=:stock, is_active=:is_active 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":name", $data['name']);
        $stmt->bindParam(":description", $data['description']);
        $stmt->bindParam(":price", $data['price']);
        $stmt->bindParam(":image", $data['image']);
        $stmt->bindParam(":category_id", $data['category_id']);
        $stmt->bindParam(":stock", $data['stock']);
        $stmt->bindParam(":is_active", $data['is_active']);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }
    
    public function deleteProduct($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>