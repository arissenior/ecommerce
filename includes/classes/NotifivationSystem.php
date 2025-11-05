<?php
class NotificationSystem {
    private $conn;
    private $table = 'notifications';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function createNotification($user_id, $type, $title, $message, $link = null) {
        $query = "INSERT INTO " . $this->table . " (user_id, type, title, message, link) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id, $type, $title, $message, $link]);
    }
    
    public function getUserNotifications($user_id, $unread_only = false) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = ?";
        
        if ($unread_only) {
            $query .= " AND is_read = 0";
        }
        
        $query .= " ORDER BY created_at DESC LIMIT 50";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function markAsRead($notification_id, $user_id) {
        $query = "UPDATE " . $this->table . " SET is_read = 1 WHERE id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$notification_id, $user_id]);
    }
    
    public function markAllAsRead($user_id) {
        $query = "UPDATE " . $this->table . " SET is_read = 1 WHERE user_id = ? AND is_read = 0";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id]);
    }
    
    public function getUnreadCount($user_id) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE user_id = ? AND is_read = 0";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['count'] ?? 0;
    }
    
    // Notifications automatiques
    public function sendOrderConfirmation($user_id, $order_id) {
        $title = "Confirmation de commande";
        $message = "Votre commande #{$order_id} a été confirmée avec succès.";
        $link = "/ecommerce/pages/order_detail.php?id={$order_id}";
        
        return $this->createNotification($user_id, 'order', $title, $message, $link);
    }
    
    public function sendShippingUpdate($user_id, $order_id, $status) {
        $title = "Mise à jour de livraison";
        $message = "Votre commande #{$order_id} est maintenant {$status}.";
        $link = "/ecommerce/pages/order_detail.php?id={$order_id}";
        
        return $this->createNotification($user_id, 'shipping', $title, $message, $link);
    }
    
    public function sendPriceDropAlert($user_id, $product_id, $old_price, $new_price) {
        $product = $this->getProductInfo($product_id);
        $title = "Baisse de prix !";
        $message = "Le prix de {$product['name']} a baissé de {$old_price}€ à {$new_price}€";
        $link = "/ecommerce/pages/product_detail.php?id={$product_id}";
        
        return $this->createNotification($user_id, 'price_alert', $title, $message, $link);
    }
    
    public function sendBackInStockAlert($user_id, $product_id) {
        $product = $this->getProductInfo($product_id);
        $title = "Produit de nouveau en stock";
        $message = "{$product['name']} est de nouveau disponible !";
        $link = "/ecommerce/pages/product_detail.php?id={$product_id}";
        
        return $this->createNotification($user_id, 'stock_alert', $title, $message, $link);
    }
    
    private function getProductInfo($product_id) {
        $query = "SELECT name FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$product_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
