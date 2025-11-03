<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config/database.php';
require_once '../src/models/CartModel.php';
require_once '../src/models/ProductModel.php';

$database = new Database();
$db = $database->getConnection();
$cartModel = new CartModel($db);
$productModel = new ProductModel($db);

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        $product_id = $input['product_id'] ?? 0;
        $quantity = $input['quantity'] ?? 1;
        
        // Vérifier si le produit existe et est en stock
        $product = $productModel->getProductById($product_id);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
            break;
        }
        
        if ($product['stock'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Stock insuffisant']);
            break;
        }
        
        if ($cartModel->addToCart($user_id, $product_id, $quantity)) {
            $cartCount = $cartModel->getCartCount($user_id);
            echo json_encode([
                'success' => true, 
                'message' => 'Produit ajouté au panier',
                'cartCount' => $cartCount
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout au panier']);
        }
        break;
        
    case 'remove':
        $product_id = $input['product_id'] ?? $_GET['product_id'] ?? 0;
        
        if ($cartModel->removeFromCart($user_id, $product_id)) {
            $cartCount = $cartModel->getCartCount($user_id);
            echo json_encode([
                'success' => true, 
                'message' => 'Produit retiré du panier',
                'cartCount' => $cartCount
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
        }
        break;
        
    case 'update':
        $product_id = $input['product_id'] ?? 0;
        $quantity = $input['quantity'] ?? 1;
        
        if ($quantity <= 0) {
            $cartModel->removeFromCart($user_id, $product_id);
        } else {
            $cartModel->updateCartItem($user_id, $product_id, $quantity);
        }
        
        $cartCount = $cartModel->getCartCount($user_id);
        echo json_encode([
            'success' => true, 
            'message' => 'Panier mis à jour',
            'cartCount' => $cartCount
        ]);
        break;
        
    case 'get':
        $cartItems = $cartModel->getCartItems($user_id);
        $total = 0;
        
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        echo json_encode([
            'success' => true, 
            'data' => [
                'items' => $cartItems,
                'total' => $total,
                'count' => count($cartItems)
            ]
        ]);
        break;
        
    case 'clear':
        if ($cartModel->clearCart($user_id)) {
            echo json_encode(['success' => true, 'message' => 'Panier vidé']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors du vidage du panier']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
        break;
}
?>