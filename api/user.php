<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config/database.php';
require_once '../src/models/UserModel.php';

$database = new Database();
$db = $database->getConnection();
$userModel = new UserModel($db);

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $user = $userModel->getUserById($user_id);
        if ($user) {
            echo json_encode(['success' => true, 'data' => $user]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Utilisateur non trouvé']);
        }
        break;
        
    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        
        $userData = [
            'first_name' => $input['first_name'] ?? '',
            'last_name' => $input['last_name'] ?? '',
            'address' => $input['address'] ?? '',
            'city' => $input['city'] ?? '',
            'postal_code' => $input['postal_code'] ?? '',
            'phone' => $input['phone'] ?? ''
        ];
        
        if ($userModel->updateUser($user_id, $userData)) {
            // Mettre à jour la session
            $_SESSION['first_name'] = $userData['first_name'];
            $_SESSION['last_name'] = $userData['last_name'];
            
            echo json_encode(['success' => true, 'message' => 'Profil mis à jour']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
        break;
}
?>