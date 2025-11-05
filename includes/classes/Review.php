<?php
class Review {
    private $conn;
    private $table_name = "reviews";

    public $id;
    public $product_id;
    public $user_id;
    public $rating;
    public $title;
    public $comment;
    public $is_approved;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Créer un avis
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET product_id=:product_id, user_id=:user_id, rating=:rating, 
                      title=:title, comment=:comment, is_approved=:is_approved";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":rating", $this->rating);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":comment", $this->comment);
        $stmt->bindParam(":is_approved", $this->is_approved);

        return $stmt->execute();
    }

    // Lire les avis d'un produit
    public function readByProduct($product_id, $approved_only = true) {
        $query = "SELECT r.*, u.first_name, u.last_name 
                  FROM " . $this->table_name . " r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.product_id = ?";

        if ($approved_only) {
            $query .= " AND r.is_approved = 1";
        }

        $query .= " ORDER BY r.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([$product_id]);

        return $stmt;
    }

    // Approuver un avis
    public function approve($review_id) {
        $query = "UPDATE " . $this->table_name . " SET is_approved = 1 WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$review_id]);
    }

    // Supprimer un avis
    public function delete($review_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$review_id]);
    }

    // Obtenir la note moyenne d'un produit
    public function getAverageRating($product_id) {
        $query = "SELECT AVG(rating) as average_rating, COUNT(*) as total_reviews 
                  FROM " . $this->table_name . " 
                  WHERE product_id = ? AND is_approved = 1";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([$product_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
