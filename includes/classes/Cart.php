<?php
class Cart {
    private $conn;
    private $table_name = "cart_items";

    public $id;
    public $user_id;
    public $product_id;
    public $quantity;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function addToCart() {
        // Vérifier si le produit est déjà dans le panier
        $query = "SELECT id, quantity FROM " . $this->table_name . " 
                  WHERE user_id=:user_id AND product_id=:product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            // Mettre à jour la quantité
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $query = "UPDATE " . $this->table_name . " 
                      SET quantity = quantity + :quantity 
                      WHERE id=:id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":quantity", $this->quantity);
            $stmt->bindParam(":id", $row['id']);
        } else {
            // Ajouter un nouvel item
            $query = "INSERT INTO " . $this->table_name . " 
                      SET user_id=:user_id, product_id=:product_id, quantity=:quantity";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $this->user_id);
            $stmt->bindParam(":product_id", $this->product_id);
            $stmt->bindParam(":quantity", $this->quantity);
        }
        
        return $stmt->execute();
    }

    public function getCartItems() {
        $query = "SELECT ci.*, p.name, p.price, p.image, p.stock 
                  FROM " . $this->table_name . " ci 
                  JOIN products p ON ci.product_id = p.id 
                  WHERE ci.user_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->user_id);
        $stmt->execute();
        
        return $stmt;
    }

    public function removeFromCart() {
        $query = "DELETE FROM " . $this->table_name . " 
                  WHERE user_id=:user_id AND product_id=:product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":product_id", $this->product_id);
        
        return $stmt->execute();
    }

    public function clearCart() {
        $query = "DELETE FROM " . $this->table_name . " WHERE user_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->user_id);
        
        return $stmt->execute();
    }
}
?>