<?php
class UserModel {
    private $conn;
    private $table = 'users';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function createUser($data) {
        $query = "INSERT INTO " . $this->table . " 
                  SET email=:email, password=:password, first_name=:first_name, 
                      last_name=:last_name, role='customer'";
        
        $stmt = $this->conn->prepare($query);
        
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":password", $data['password']);
        $stmt->bindParam(":first_name", $data['first_name']);
        $stmt->bindParam(":last_name", $data['last_name']);
        
        return $stmt->execute();
    }
    
    public function login($email, $password) {
        $query = "SELECT id, email, password, first_name, last_name, role 
                  FROM " . $this->table . " 
                  WHERE email = ? LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                unset($user['password']);
                return $user;
            }
        }
        return false;
    }
    
    public function getUserById($id) {
        $query = "SELECT id, email, first_name, last_name, address, city, postal_code, phone 
                  FROM " . $this->table . " 
                  WHERE id = ? LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function updateUser($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET first_name=:first_name, last_name=:last_name, 
                      address=:address, city=:city, postal_code=:postal_code, phone=:phone 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":first_name", $data['first_name']);
        $stmt->bindParam(":last_name", $data['last_name']);
        $stmt->bindParam(":address", $data['address']);
        $stmt->bindParam(":city", $data['city']);
        $stmt->bindParam(":postal_code", $data['postal_code']);
        $stmt->bindParam(":phone", $data['phone']);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }
    
    public function getAllUsers() {
        $query = "SELECT id, email, first_name, last_name, role, created_at 
                  FROM " . $this->table . " 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>