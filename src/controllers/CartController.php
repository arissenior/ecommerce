<?php
class CartController {
    private $cartModel;
    private $productModel;
    
    public function __construct($db) {
        $this->cartModel = new CartModel($db);
        $this->productModel = new ProductModel($db);
    }
    
    public function view() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ecommerce/pages/login.php");
            exit;
        }
        
        $cartItems = $this->cartModel->getCartItems($_SESSION['user_id']);
        $total = 0;
        
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return [
            'view' => 'front/cart.php',
            'data' => [
                'cartItems' => $cartItems,
                'total' => $total
            ]
        ];
    }
    
    public function add() {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Non connecté']);
            return;
        }
        
        $product_id = $_POST['product_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        
        $product = $this->productModel->getProductById($product_id);
        
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
            return;
        }
        
        if ($this->cartModel->addToCart($_SESSION['user_id'], $product_id, $quantity)) {
            echo json_encode(['success' => true, 'message' => 'Produit ajouté au panier']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout au panier']);
        }
    }
    
    public function remove() {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Non connecté']);
            return;
        }
        
        $product_id = $_GET['product_id'] ?? 0;
        
        if ($this->cartModel->removeFromCart($_SESSION['user_id'], $product_id)) {
            echo json_encode(['success' => true, 'message' => 'Produit retiré du panier']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
        }
    }
    
    public function update() {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Non connecté']);
            return;
        }
        
        $product_id = $_POST['product_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        
        if ($quantity <= 0) {
            $this->cartModel->removeFromCart($_SESSION['user_id'], $product_id);
        } else {
            $this->cartModel->updateCartItem($_SESSION['user_id'], $product_id, $quantity);
        }
        
        echo json_encode(['success' => true, 'message' => 'Panier mis à jour']);
    }
}
?>