<?php
class CartModel {
    private $conn;
    private $table = 'cart_items';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function getCartItems($user_id) {
        $query = "SELECT ci.*, p.name, p.price, p.image, p.stock 
                  FROM " . $this->table . " ci 
                  JOIN products p ON ci.product_id = p.id 
                  WHERE ci.user_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function addToCart($user_id, $product_id, $quantity = 1) {
        // Vérifier si l'article existe déjà
        $query = "SELECT id, quantity FROM " . $this->table . " 
                  WHERE user_id = ? AND product_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $product_id]);
        
        if ($stmt->rowCount() > 0) {
            // Mettre à jour la quantité
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $query = "UPDATE " . $this->table . " 
                      SET quantity = quantity + ? 
                      WHERE id = ?";
            
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$quantity, $row['id']]);
        } else {
            // Ajouter un nouvel article
            $query = "INSERT INTO " . $this->table . " 
                      SET user_id = ?, product_id = ?, quantity = ?";
            
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$user_id, $product_id, $quantity]);
        }
    }
    
    public function removeFromCart($user_id, $product_id) {
        $query = "DELETE FROM " . $this->table . " 
                  WHERE user_id = ? AND product_id = ?";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id, $product_id]);
    }
    
    public function updateCartItem($user_id, $product_id, $quantity) {
        $query = "UPDATE " . $this->table . " 
                  SET quantity = ? 
                  WHERE user_id = ? AND product_id = ?";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$quantity, $user_id, $product_id]);
    }
    
    public function clearCart($user_id) {
        $query = "DELETE FROM " . $this->table . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id]);
    }
    
    public function getCartCount($user_id) {
        $query = "SELECT SUM(quantity) as total FROM " . $this->table . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
}
?>