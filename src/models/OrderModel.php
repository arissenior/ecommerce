<?php
class OrderModel {
    private $conn;
    private $table = 'orders';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function createOrder($orderData, $cartItems) {
        try {
            $this->conn->beginTransaction();
            
            // Créer la commande
            $query = "INSERT INTO " . $this->table . " 
                      SET user_id=:user_id, total_amount=:total_amount, status='en_attente',
                          shipping_address=:shipping_address, billing_address=:billing_address,
                          payment_method=:payment_method";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $orderData['user_id']);
            $stmt->bindParam(":total_amount", $orderData['total_amount']);
            $stmt->bindParam(":shipping_address", $orderData['shipping_address']);
            $stmt->bindParam(":billing_address", $orderData['billing_address']);
            $stmt->bindParam(":payment_method", $orderData['payment_method']);
            
            $stmt->execute();
            $order_id = $this->conn->lastInsertId();
            
            // Ajouter les articles de la commande
            foreach ($cartItems as $item) {
                $total_price = $item['price'] * $item['quantity'];
                
                $query = "INSERT INTO order_items 
                          SET order_id=:order_id, product_id=:product_id, 
                              quantity=:quantity, unit_price=:unit_price, total_price=:total_price";
                
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(":order_id", $order_id);
                $stmt->bindParam(":product_id", $item['product_id']);
                $stmt->bindParam(":quantity", $item['quantity']);
                $stmt->bindParam(":unit_price", $item['price']);
                $stmt->bindParam(":total_price", $total_price);
                $stmt->execute();
                
                // Mettre à jour le stock
                $query = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stmt = $this->conn->prepare($query);
                $stmt->execute([$item['quantity'], $item['product_id']]);
            }
            
            $this->conn->commit();
            return $order_id;
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
    
    public function getOrderById($order_id, $user_id = null) {
        $query = "SELECT o.*, u.first_name, u.last_name, u.email 
                  FROM " . $this->table . " o 
                  JOIN users u ON o.user_id = u.id 
                  WHERE o.id = ?";
        
        if ($user_id) {
            $query .= " AND o.user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$order_id, $user_id]);
        } else {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$order_id]);
        }
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getOrderItems($order_id) {
        $query = "SELECT oi.*, p.name, p.image 
                  FROM order_items oi 
                  JOIN products p ON oi.product_id = p.id 
                  WHERE oi.order_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$order_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getUserOrders($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = ? 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAllOrders() {
        $query = "SELECT o.*, u.first_name, u.last_name, u.email 
                  FROM " . $this->table . " o 
                  JOIN users u ON o.user_id = u.id 
                  ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updateOrderStatus($order_id, $status) {
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$status, $order_id]);
    }
    
    public function getOrdersByStatus($status) {
        $query = "SELECT o.*, u.first_name, u.last_name, u.email 
                  FROM " . $this->table . " o 
                  JOIN users u ON o.user_id = u.id 
                  WHERE o.status = ? 
                  ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$status]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>