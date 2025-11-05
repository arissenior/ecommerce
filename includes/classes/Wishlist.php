<?php
class Wishlist {
    private $conn;
    private $table = 'wishlists';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function addToWishlist($user_id, $product_id) {
        // Vérifier si déjà dans la wishlist
        $query = "SELECT id FROM " . $this->table . " WHERE user_id = ? AND product_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $product_id]);
        
        if ($stmt->rowCount() > 0) {
            return false; // Déjà dans la wishlist
        }
        
        $query = "INSERT INTO " . $this->table . " (user_id, product_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id, $product_id]);
    }
    
    public function removeFromWishlist($user_id, $product_id) {
        $query = "DELETE FROM " . $this->table . " WHERE user_id = ? AND product_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id, $product_id]);
    }
    
    public function getUserWishlist($user_id) {
        $query = "SELECT w.*, p.name, p.price, p.image, p.stock, p.slug 
                  FROM " . $this->table . " w 
                  JOIN products p ON w.product_id = p.id 
                  WHERE w.user_id = ? AND p.is_active = 1 
                  ORDER BY w.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function isInWishlist($user_id, $product_id) {
        $query = "SELECT id FROM " . $this->table . " WHERE user_id = ? AND product_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $product_id]);
        
        return $stmt->rowCount() > 0;
    }
    
    public function getWishlistCount($user_id) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['count'] ?? 0;
    }
}
?>
