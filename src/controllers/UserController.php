<?php
class UserController {
    private $userModel;
    
    public function __construct($db) {
        $this->userModel = new UserModel($db);
    }
    
    public function login() {
        $error = '';
        
        if ($_POST) {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = $this->userModel->login($email, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['role'] = $user['role'];
                
                header("Location: /ecommerce/pages/index.php");
                exit;
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        }
        
        return [
            'view' => 'front/user/login.php',
            'data' => ['error' => $error]
        ];
    }
    
    public function register() {
        $error = '';
        
        if ($_POST) {
            $userData = [
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? ''
            ];
            
            if ($this->userModel->createUser($userData)) {
                header("Location: /ecommerce/pages/login.php?message=Inscription réussie");
                exit;
            } else {
                $error = "Erreur lors de l'inscription. L'email existe peut-être déjà.";
            }
        }
        
        return [
            'view' => 'front/user/register.php',
            'data' => ['error' => $error]
        ];
    }
    
    public function profile() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ecommerce/pages/login.php");
            exit;
        }
        
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        
        if ($_POST) {
            $userData = [
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'address' => $_POST['address'] ?? '',
                'city' => $_POST['city'] ?? '',
                'postal_code' => $_POST['postal_code'] ?? '',
                'phone' => $_POST['phone'] ?? ''
            ];
            
            if ($this->userModel->updateUser($_SESSION['user_id'], $userData)) {
                $_SESSION['first_name'] = $userData['first_name'];
                $_SESSION['last_name'] = $userData['last_name'];
                $user = $this->userModel->getUserById($_SESSION['user_id']);
            }
        }
        
        return [
            'view' => 'front/user/profile.php',
            'data' => ['user' => $user]
        ];
    }
    
    public function logout() {
        session_destroy();
        header("Location: /ecommerce/pages/login.php");
        exit;
    }
}
?>