<?php
class ProductCompare {
    private $conn;
    private $table_name = "product_compare";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ajouter un produit à la comparaison
    public function addProduct($user_id, $product_id) {
        // Vérifier la limite (par exemple, 4 produits max)
        $count = $this->getCompareCount($user_id);
        if ($count >= 4) {
            return false;
        }

        // Vérifier si le produit est déjà dans la liste
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE user_id = ? AND product_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id, $product_id]);

        if ($stmt->rowCount() > 0) {
            return false;
        }

        $query = "INSERT INTO " . $this->table_name . " (user_id, product_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id, $product_id]);
    }

    // Retirer un produit de la comparaison
    public function removeProduct($user_id, $product_id) {
        $query = "DELETE FROM " . $this->table_name . " 
                  WHERE user_id = ? AND product_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id, $product_id]);
    }

    // Obtenir la liste de comparaison d'un utilisateur
    public function getCompareList($user_id) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " pc 
                  JOIN products p ON pc.product_id = p.id 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE pc.user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtenir le nombre de produits dans la liste de comparaison
    public function getCompareCount($user_id) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }

    // Vider la liste de comparaison
    public function clearCompareList($user_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$user_id]);
    }
}
?>
