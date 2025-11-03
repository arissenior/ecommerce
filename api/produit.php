<?php
header('Content-Type: application/json');
require_once '../includes/config/database.php';
require_once '../src/models/ProductModel.php';

$database = new Database();
$db = $database->getConnection();
$productModel = new ProductModel($db);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        if ($action === 'search') {
            $search = $_GET['q'] ?? '';
            $products = $productModel->searchProducts($search);
            echo json_encode(['success' => true, 'data' => $products]);
        } elseif ($action === 'detail') {
            $id = $_GET['id'] ?? 0;
            $product = $productModel->getProductById($id);
            if ($product) {
                echo json_encode(['success' => true, 'data' => $product]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
            }
        } else {
            $products = $productModel->getAllProducts();
            echo json_encode(['success' => true, 'data' => $products]);
        }
        break;
        
    case 'POST':
        // Ajouter un produit (admin seulement)
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            break;
        }
        
        if ($productModel->createProduct($input)) {
            echo json_encode(['success' => true, 'message' => 'Produit créé avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la création']);
        }
        break;
        
    case 'PUT':
        // Modifier un produit (admin seulement)
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            break;
        }
        
        $id = $_GET['id'] ?? 0;
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($productModel->updateProduct($id, $input)) {
            echo json_encode(['success' => true, 'message' => 'Produit mis à jour']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
        }
        break;
        
    case 'DELETE':
        // Supprimer un produit (admin seulement)
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            break;
        }
        
        $id = $_GET['id'] ?? 0;
        
        if ($productModel->deleteProduct($id)) {
            echo json_encode(['success' => true, 'message' => 'Produit supprimé']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
        break;
}
?>